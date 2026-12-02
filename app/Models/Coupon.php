<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ProductVariant;
use App\Models\User;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'image_path', 'discount_type', 'discount_value',
        'minimum_order_amount', 'max_discount_amount', 'starts_at', 'ends_at',
        'is_active', 'visibility', 'assigned_user_id', 'max_uses',
        'max_uses_per_customer', 'new_customers_only',
    ];

    protected $casts = [
        'discount_value' => 'decimal:3',
        'minimum_order_amount' => 'decimal:3',
        'max_discount_amount' => 'decimal:3',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'max_uses' => 'integer',
        'max_uses_per_customer' => 'integer',
        'new_customers_only' => 'boolean',
    ];

    public function excludedVariants(): BelongsToMany
    {
        return $this->belongsToMany(ProductVariant::class, 'coupon_excluded_variants');
    }

    public function excludedProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'coupon_excluded_products');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    /**
     * Visibility controls listing only. Customer assignment is a separate restriction.
     * A private coupon without an assigned user is redeemable by anyone who knows its code.
     */
    public function isAvailableTo(?User $user): bool
    {
        return $this->assigned_user_id === null
            || ($user !== null && (int) $this->assigned_user_id === (int) $user->id);
    }

    public function isCurrentlyValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }

        return !$this->hasReachedTotalUsageLimit();
    }

    public function meetsMinimumOrder(float $subtotal): bool
    {
        return $subtotal >= (float) $this->minimum_order_amount;
    }

    public function usageCount(): int
    {
        return $this->usages()
            ->whereHas('order', fn ($query) => $query->whereNotIn('status', ['cancelled', 'canceled', 'refunded'])
                ->whereNotIn('payment_status', ['failed', 'cancelled', 'refunded']))
            ->lockForUpdate()
            ->get(['coupon_usages.id'])
            ->count();
    }

    public function hasReachedTotalUsageLimit(): bool
    {
        return $this->max_uses !== null && $this->usageCount() >= (int) $this->max_uses;
    }

    public function remainingUses(): ?int
    {
        if ($this->max_uses === null) {
            return null;
        }

        return max(0, (int) $this->max_uses - $this->usageCount());
    }

    /**
     * Check customer restrictions and per-customer usage caps.
     * Guests may defer identity-based checks while applying the coupon in the cart;
     * checkout always rechecks with the customer's phone/email.
     */
    public function canBeUsedBy(
        ?User $user,
        ?string $phone = null,
        ?string $email = null,
        bool $deferUnknownGuestIdentity = false
    ): bool {
        if (!$this->isAvailableTo($user) || $this->hasReachedTotalUsageLimit()) {
            return false;
        }

        $phone = $phone ?: $user?->phone;
        $email = $email ?: $user?->email;
        $normalizedPhone = self::normalizePhone($phone);
        $normalizedEmail = self::normalizeEmail($email);
        $hasIdentity = $user !== null || $normalizedPhone !== null || $normalizedEmail !== null;

        if (!$hasIdentity) {
            return $deferUnknownGuestIdentity;
        }

        if ($this->max_uses_per_customer !== null
            && $this->usageCountForCustomer($user, $normalizedPhone, $normalizedEmail) >= (int) $this->max_uses_per_customer) {
            return false;
        }

        if ($this->new_customers_only
            && !$this->isNewCustomer($user, $phone, $email)) {
            return false;
        }

        return true;
    }

    public function usageCountForCustomer(?User $user, ?string $phone, ?string $email): int
    {
        return $this->usages()
            ->whereHas('order', fn ($query) => $query->whereNotIn('status', ['cancelled', 'canceled', 'refunded'])
                ->whereNotIn('payment_status', ['failed', 'cancelled', 'refunded']))
            ->where(function ($query) use ($user, $phone, $email) {
                $hasCondition = false;

                if ($user) {
                    $query->where('user_id', $user->id);
                    $hasCondition = true;
                }

                if ($phone) {
                    $method = $hasCondition ? 'orWhere' : 'where';
                    $query->{$method}('customer_phone', $phone);
                    $hasCondition = true;
                }

                if ($email) {
                    $method = $hasCondition ? 'orWhere' : 'where';
                    $query->{$method}('customer_email', $email);
                }
            })
            ->lockForUpdate()
            ->get(['coupon_usages.id'])
            ->count();
    }

    public function isNewCustomer(?User $user, ?string $phone, ?string $email): bool
    {
        $normalizedPhone = self::normalizePhone($phone);
        $normalizedEmail = self::normalizeEmail($email);

        if (!$user && !$normalizedPhone && !$normalizedEmail) {
            return false;
        }

        $orders = Order::query()
            ->whereNotIn('status', ['cancelled', 'canceled', 'refunded'])
            ->whereNotIn('payment_status', ['failed', 'cancelled', 'refunded'])
            ->where(function ($query) use ($user, $normalizedPhone, $phone, $normalizedEmail, $email) {
                $hasCondition = false;

                if ($user) {
                    $query->where('user_id', $user->id);
                    $hasCondition = true;
                }

                if ($phone) {
                    $method = $hasCondition ? 'orWhereRaw' : 'whereRaw';
                    $query->{$method}(
                        "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', ''), '(', ''), ')', '') = ?",
                        [$normalizedPhone]
                    );
                    $hasCondition = true;
                }

                if ($email) {
                    $method = $hasCondition ? 'orWhereRaw' : 'whereRaw';
                    $query->{$method}('LOWER(email) = ?', [$normalizedEmail]);
                }
            });

        return !$orders->lockForUpdate()->first(['id']);
    }

    public static function normalizePhone(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        return $digits !== '' ? $digits : null;
    }

    public static function normalizeEmail(?string $email): ?string
    {
        $email = strtolower(trim((string) $email));
        return $email !== '' ? $email : null;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (!$this->isCurrentlyValid() || !$this->meetsMinimumOrder($subtotal)) {
            return 0;
        }

        return $this->applyRate($subtotal);
    }

    public function calculateDiscountForCart(array $cartItems): float
    {
        $fullSubtotal = array_sum(array_map(
            fn ($item) => (float) ($item['line_total'] ?? ((float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 0))),
            $cartItems
        ));

        if (!$this->isCurrentlyValid() || !$this->meetsMinimumOrder($fullSubtotal)) {
            return 0;
        }

        $excludedIds = $this->excludedProducts()->pluck('products.id')->all();
        $excludedVariantIds = $this->excludedVariants()->pluck('product_variants.id')->all();

        $discountableSubtotal = array_sum(array_map(
            fn ($item) => (
                in_array((int) ($item['product_id'] ?? 0), $excludedIds, true)
                || in_array((int) ($item['product_variant_id'] ?? 0), $excludedVariantIds, true)
            ) ? 0 : (float) ($item['line_total'] ?? ((float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 0))),
            $cartItems
        ));

        return $this->applyRate($discountableSubtotal);
    }

    private function applyRate(float $amount): float
    {
        if ($amount <= 0) {
            return 0;
        }

        $discount = $this->discount_type === 'percentage'
            ? $amount * ((float) $this->discount_value / 100)
            : (float) $this->discount_value;

        if ($this->max_discount_amount !== null) {
            $discount = min($discount, (float) $this->max_discount_amount);
        }

        return round(min($discount, $amount), 3);
    }
}
