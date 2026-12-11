<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use App\Models\ProductVariant;
use App\Models\ProductVariantStock;
use App\Models\StockMovement;
use App\Services\GiftOptions;
use App\Services\BankMuscatPaymentService;
use App\Services\ShippingQuoteService;
use App\Services\StorefrontCartService;
use App\Services\ThawaniPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly StorefrontCartService $cartService,
        private readonly ShippingQuoteService $shipping,
        private readonly ThawaniPaymentService $thawani,
        private readonly BankMuscatPaymentService $bankMuscat,
        private readonly GiftOptions $giftOptions
    ) {
    }

    /**
     * عرض صفحة إتمام الطلب مع بيانات السلة الحالية.
     */
    public function index(Request $request)
    {
        $cartItems = $this->cartService->refresh(
            $request->session()->get('cart', [])
        );

        $request->session()->put('cart', $cartItems);

        if ($this->cartService->hasStockIssues($cartItems)) {
            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' =>
                        'تغير مخزون أحد المنتجات. عدّل السلة قبل إتمام الطلب.',
                ]);
        }

        $subtotal = collect($cartItems)->sum(function ($item) {
            $price = (float) ($item['price'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 0);

            return $price * $quantity;
        });

        $coupon = null;
        $discountAmount = 0;

        $couponCode = $request->session()->get('coupon_code');

        if ($couponCode) {
            $coupon = Coupon::query()
                ->where('code', strtoupper(trim($couponCode)))
                ->first();

            if (
                !$coupon
                || !$coupon->isCurrentlyValid()
                || !$coupon->meetsMinimumOrder((float) $subtotal)
                || !$coupon->canBeUsedBy($request->user(), $request->input('phone'), $request->input('email'), true)
            ) {
                $request->session()->forget('coupon_code');
                $coupon = null;
            } else {
                $discountAmount = $coupon->calculateDiscountForCart(array_values($cartItems));
            }
        }

        $addresses = collect();
        $defaultAddress = null;

        if ($request->user()) {
            $addresses = CustomerAddress::query()
                ->where('user_id', $request->user()->id)
                ->where('is_active', true)
                ->orderByDesc('is_default')
                ->latest()
                ->get();

            $defaultAddress = $addresses->first();
        }

        $initialQuote = $this->shipping->quote(
            'standard',
            $defaultAddress?->governorate,
            $defaultAddress?->wilayat,
            (float) $subtotal,
            'cod'
        );

        $shippingFee = (float) $initialQuote['fee'];
        $total = max(
            (float) $subtotal + $shippingFee - $discountAmount,
            0
        );

        $checkoutToken = $request->session()->get(
            'checkout_token'
        );

        $thawaniAvailable = $this->thawani->enabled();
        $bankMuscatAvailable = $this->bankMuscat->enabled();

        if (
            ! is_string($checkoutToken)
            || strlen($checkoutToken) !== 64
        ) {
            $checkoutToken = bin2hex(random_bytes(32));
            $request->session()->put(
                'checkout_token',
                $checkoutToken
            );
        }

        $giftCards = $this->giftOptions->activeCards();
        $giftPhrases = $this->giftOptions->activePhrases();

        return view('checkout.index', compact(
            'cartItems',
            'subtotal',
            'coupon',
            'discountAmount',
            'shippingFee',
            'total',
            'addresses',
            'defaultAddress',
            'initialQuote',
            'checkoutToken',
            'thawaniAvailable',
            'bankMuscatAvailable',
            'giftCards',
            'giftPhrases'
        ));
    }

    public function quote(Request $request)
    {
        $validated = $request->validate([
            'delivery' => [
                'required',
                'in:office,courier,pickup,international',
            ],
            'payment' => [
                'required',
                'in:cod,transfer,thawani,bank_muscat',
            ],
            'governorate' => [
                'nullable',
                'string',
                'max:100',
            ],
            'wilayat' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $cart = $this->cartService->refresh(
            $request->session()->get('cart', [])
        );

        if (empty($cart)) {
            return response()->json([
                'message' => 'السلة فارغة.',
            ], 422);
        }

        $subtotal = $this->cartService->subtotal($cart);
        $discount = $this->couponDiscount(
            $request,
            $subtotal
        );

        $weightKg = $validated['delivery'] === 'international'
            ? $this->cartWeightKg($cart)
            : 0.0;

        $quote = $this->shipping->quote(
            $validated['delivery'],
            $validated['governorate'] ?? null,
            $validated['wilayat'] ?? null,
            $subtotal,
            $validated['payment'],
            $weightKg
        );

        return response()->json([
            ...$quote,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => round(
                max(
                    $subtotal
                    + (float) $quote['fee']
                    - $discount,
                    0
                ),
                3
            ),
        ]);
    }

    /**
     * حفظ الطلب الحقيقي.
     */
    public function store(Request $request)
    {
        $request->merge([
            'phone' => $this->normalizeOmanPhone(
                (string) $request->input('phone', '')
            ),
        ]);

        $validated = $request->validate([
            'checkout_token' => [
                'required',
                'string',
                'size:64',
            ],
            'customer_address_id' => [
                'nullable',
                'integer',
                'exists:customer_addresses,id',
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => [
                'required',
                'digits:8',
                'regex:/^[279]\d{7}$/',
            ],
            'email' => ['required_if:payment,transfer', 'nullable', 'email', 'max:255'],
            'governorate' => [
                Rule::requiredIf(
                    in_array($request->input('delivery'), ['office', 'courier'], true)
                ),
                'nullable',
                'string',
                'max:100',
            ],
            'wilayat' => [
                Rule::requiredIf(
                    in_array($request->input('delivery'), ['office', 'courier'], true)
                ),
                'nullable',
                'string',
                'max:100',
            ],
            'address' => [
                Rule::requiredIf(
                    in_array($request->input('delivery'), ['office', 'courier', 'international'], true)
                ),
                'nullable',
                'string',
                'max:2000',
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_gift' => [
                'nullable',
                'boolean',
            ],
            'gift_message' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'gift_card_id' => [
                'nullable',
                'string',
                'max:50',
            ],
            'delivery' => ['required', 'in:office,courier,pickup,international'],
            'payment' => ['required', 'in:cod,transfer,thawani,bank_muscat'],
        ]);

        if (
            $validated['payment'] === 'thawani'
            && ! $this->thawani->enabled()
        ) {
            throw ValidationException::withMessages([
                'checkout' =>
                    'بوابة ثواني مغلقة حاليًا. اختر طريقة دفع أخرى.',
            ]);
        }

        if (
            $validated['payment'] === 'bank_muscat'
            && ! $this->bankMuscat->enabled()
        ) {
            throw ValidationException::withMessages([
                'checkout' =>
                    'الدفع عبر بنك مسقط غير مفعّل حاليًا. اختر طريقة أخرى.',
            ]);
        }

        $sessionToken = $request->session()->get(
            'checkout_token'
        );

        if (
            ! is_string($sessionToken)
            || ! hash_equals(
                $sessionToken,
                $validated['checkout_token']
            )
        ) {
            throw ValidationException::withMessages([
                'checkout' =>
                    'انتهت جلسة إتمام الطلب. حدّث الصفحة وحاول مرة أخرى.',
            ]);
        }

        $existingOrder = Order::query()
            ->where(
                'checkout_token',
                $validated['checkout_token']
            )
            ->first();

        if ($existingOrder) {
            if ($existingOrder->payment_status === 'paid') {
                return $this->completeCheckout(
                    $request,
                    $existingOrder
                );
            }

            if ($existingOrder->payment_method === 'thawani') {
                return $this->startThawaniPayment(
                    $request,
                    $existingOrder
                );
            }

            if ($existingOrder->payment_method === 'bank_muscat') {
                return $this->startBankMuscatPayment(
                    $request,
                    $existingOrder
                );
            }

            return $this->completeCheckout(
                $request,
                $existingOrder
            );
        }

        $address = null;

        if (! empty($validated['customer_address_id'])) {
            $address = CustomerAddress::query()
                ->whereKey(
                    $validated['customer_address_id']
                )
                ->where('user_id', $request->user()?->id)
                ->where('is_active', true)
                ->first();

            if (! $address) {
                throw ValidationException::withMessages([
                    'customer_address_id' =>
                        'العنوان المحفوظ غير صالح لهذا الحساب.',
                ]);
            }
        }

        $cart = $this->cartService->refresh(
            $request->session()->get('cart', [])
        );
        $couponCode = $request->session()->get('coupon_code');

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->withErrors([
                    'cart' => 'السلة فارغة. أضف منتجًا قبل إتمام الطلب.',
                ]);
        }

        $this->cartService->syncAbandonedCart(
            $request,
            $cart,
            [
                'name' => trim(
                    $validated['first_name']
                    . ' '
                    . $validated['last_name']
                ),
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
            ]
        );

        $customerUser = $request->user();
        $customerPhone = $validated['phone'] ?? null;
        $customerEmail = $validated['email'] ?? null;

        $order = DB::transaction(function () use (
            $validated,
            $cart,
            $couponCode,
            $address,
            $customerUser,
            $customerPhone,
            $customerEmail
        ) {
            $preparedItems = [];
            $subtotal = 0;

            foreach ($cart as $item) {
                $variantId = (int) ($item['product_variant_id'] ?? 0);
                $quantity = (int) ($item['quantity'] ?? 0);

                if ($variantId <= 0 || $quantity <= 0) {
                    throw ValidationException::withMessages([
                        'cart' => 'توجد بيانات غير صحيحة في السلة.',
                    ]);
                }

                $variant = ProductVariant::with('product')
                    ->lockForUpdate()
                    ->find($variantId);

                if (!$variant || !$variant->product) {
                    throw ValidationException::withMessages([
                        'cart' => 'أحد المنتجات لم يعد متاحًا.',
                    ]);
                }

                if (!$variant->is_active || !$variant->product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'أحد المنتجات لم يعد متاحًا للبيع.',
                    ]);
                }

                $warehouseStocks = ProductVariantStock::query()
                    ->with('warehouse')
                    ->where('product_variant_id', $variant->id)
                    ->lockForUpdate()
                    ->get()
                    ->sortByDesc(fn ($stock) => (int) ($stock->warehouse?->is_default ?? 0))
                    ->values();

                $usesWarehouseStock = $warehouseStocks->isNotEmpty();

                $stockBefore = $usesWarehouseStock
                    ? (int) $warehouseStocks->sum(function ($stock) {
                        return max(
                            (int) $stock->quantity
                            - (int) $stock->reserved_quantity
                            - (int) $stock->damaged_quantity
                            - (int) $stock->sample_quantity,
                            0
                        );
                    })
                    : (int) ($variant->stock_quantity ?? 0);

                if ($quantity > $stockBefore) {
                    throw ValidationException::withMessages([
                        'cart' => 'الكمية المطلوبة لأحد المنتجات أكبر من الكمية المتوفرة.',
                    ]);
                }

                $unitPrice = $variant->price !== null
                    ? (float) $variant->price
                    : (float) ($variant->product->price ?? 0);

                $lineTotal = $unitPrice * $quantity;
                $subtotal += $lineTotal;

                $preparedItems[] = [
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'warehouse_stocks' => $warehouseStocks,
                    'uses_warehouse_stock' => $usesWarehouseStock,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                    'cart_item' => $item,
                ];
            }

            $subtotal = round($subtotal, 3);

            $discountAmount = 0;
            $appliedCouponCode = null;
            $coupon = null;

            /*
             |--------------------------------------------------------------
             | إعادة التحقق من الكوبون من قاعدة البيانات
             |--------------------------------------------------------------
             | لا نعتمد على قيمة الخصم الموجودة في الواجهة أو Session.
             | يتم حساب الخصم هنا من جديد اعتمادًا على الأسعار الحقيقية
             | الموجودة في قاعدة البيانات وقت إنشاء الطلب.
             */
            if ($couponCode) {
                $coupon = Coupon::query()
                    ->where('code', strtoupper(trim($couponCode)))
                    ->lockForUpdate()
                    ->first();

                if (!$coupon) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'رمز الكوبون لم يعد موجودًا.',
                    ]);
                }

                if (
                    !$coupon->isCurrentlyValid()
                    || !$coupon->canBeUsedBy($customerUser, $customerPhone, $customerEmail)
                ) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'هذا الكوبون غير فعال أو انتهت صلاحيته.',
                    ]);
                }

                if (!$coupon->meetsMinimumOrder($subtotal)) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'الحد الأدنى لاستخدام هذا الكوبون هو '
                            . number_format(
                                (float) $coupon->minimum_order_amount,
                                3
                            )
                            . ' ر.ع.',
                    ]);
                }
        $cartItems = session()->get("cart", []);

                $discountAmount = $coupon->calculateDiscountForCart(array_values($cartItems));
                $appliedCouponCode = $coupon->code;
            }

            $weightKg = $validated['delivery'] === 'international'
                ? collect($preparedItems)->sum(
                    fn ($prepared) => (float) ($prepared['variant']->product->weight ?? 0) * $prepared['quantity']
                )
                : 0.0;

            $shippingQuote = $this->shipping->quote(
                $validated['delivery'],
                $validated['governorate'] ?? null,
                $validated['wilayat'] ?? null,
                $subtotal,
                $validated['payment'],
                $weightKg
            );

            if (
                in_array($validated['delivery'], ['office', 'courier', 'international'], true)
                && ! ($shippingQuote['configured'] ?? false)
            ) {
                throw ValidationException::withMessages([
                    'delivery' => 'لا يتوفر سعر شحن لهذا العنوان. اختاري الاستلام من المتجر أو تواصلي معنا.',
                ]);
            }

            $shippingFee =
                (float) $shippingQuote['fee'];

            $total = max(
                $subtotal + $shippingFee - $discountAmount,
                0
            );

            $total = round($total, 3);

            do {
                $orderNumber = 'LA-'
                    . now()->format('YmdHis')
                    . '-'
                    . random_int(1000, 9999);
            } while (
                Order::where('order_number', $orderNumber)->exists()
            );

            $order = Order::create([
                'order_number' => $orderNumber,
                'checkout_token' =>
                    $validated['checkout_token'],
                'user_id' => auth()->id(),
                'customer_address_id' => $address?->id,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'governorate' => match ($validated['delivery']) {
                    'pickup' => 'استلام من المتجر',
                    'international' => 'شحن دولي',
                    default => $validated['governorate'],
                },
                'wilayat' => match ($validated['delivery']) {
                    'pickup' => 'استلام من المتجر',
                    'international' => 'شحن دولي',
                    default => $validated['wilayat'],
                },
                'address' =>
                    $validated['delivery'] === 'pickup'
                        ? 'استلام من المتجر'
                        : $validated['address'],
                'notes' => $validated['notes'] ?? null,
                'is_gift' => (bool)
                    ($validated['is_gift'] ?? false),
                'gift_message' =>
                    $validated['gift_message'] ?? null,
                'gift_card_name' => ($validated['is_gift'] ?? false)
                    ? collect($this->giftOptions->activeCards())
                        ->firstWhere('id', $validated['gift_card_id'] ?? null)['name'] ?? null
                    : null,
                'delivery_method' => $validated['delivery'],
                'shipping_zone_id' =>
                    $shippingQuote['shipping_zone_id'],
                'shipping_service_id' =>
                    $shippingQuote['shipping_service_id'],
                'shipping_fee' => $shippingFee,
                'payment_method' => $validated['payment'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'currency' => 'OMR',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'coupon_code' => $appliedCouponCode,
                'total' => $total,
            ]);

            if ($coupon && $appliedCouponCode !== null) {
                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'order_id' => $order->id,
                    'user_id' => $customerUser?->id,
                    'customer_phone' => Coupon::normalizePhone($customerPhone),
                    'customer_email' => Coupon::normalizeEmail($customerEmail),
                    'discount_amount' => $discountAmount,
                    'used_at' => now(),
                ]);
            }

            foreach ($preparedItems as $prepared) {
                $variant = $prepared['variant'];
                $product = $variant->product;
                $quantity = $prepared['quantity'];
                $stockBefore = $prepared['stock_before'];
                $stockAfter = $stockBefore - $quantity;
                $cartItem = $prepared['cart_item'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'product_name_ar' => $product->name_ar,
                    'product_name_en' => $product->name_en ?? null,
                    'sku' => $variant->sku ?? $product->sku,
                    'color_name_ar' => $variant->color_name_ar ?? null,
                    'color_name_en' => $variant->color_name_en ?? null,
                    'size' => $variant->size ?? null,
                    'quantity' => $quantity,
                    'unit_price' => $prepared['unit_price'],
                    'line_total' => $prepared['line_total'],
                    'image' => $cartItem['image'] ?? null,
                ]);

                $allocationNotes = [];

                if ($prepared['uses_warehouse_stock']) {
                    $remaining = $quantity;

                    foreach ($prepared['warehouse_stocks'] as $warehouseStock) {
                        if ($remaining <= 0) {
                            break;
                        }

                        $availableHere = max(
                            (int) $warehouseStock->quantity
                            - (int) $warehouseStock->reserved_quantity
                            - (int) $warehouseStock->damaged_quantity
                            - (int) $warehouseStock->sample_quantity,
                            0
                        );

                        if ($availableHere <= 0) {
                            continue;
                        }

                        $take = min($remaining, $availableHere);
                        $warehouseStock->quantity = (int) $warehouseStock->quantity - $take;
                        $warehouseStock->save();

                        $allocationNotes[] = ($warehouseStock->warehouse?->name ?? ('#' . $warehouseStock->warehouse_id))
                            . ': ' . $take;

                        $remaining -= $take;
                    }

                    if ($remaining > 0) {
                        throw ValidationException::withMessages([
                            'cart' => 'تعذر خصم كامل الكمية من المخازن. أعد المحاولة.',
                        ]);
                    }

                    $stockAfter = (int) ProductVariantStock::query()
                        ->where('product_variant_id', $variant->id)
                        ->get()
                        ->sum(function ($stock) {
                            return max(
                                (int) $stock->quantity
                                - (int) $stock->reserved_quantity
                                - (int) $stock->damaged_quantity
                                - (int) $stock->sample_quantity,
                                0
                            );
                        });
                } else {
                    $stockAfter = $stockBefore - $quantity;
                }

                $variant->stock_quantity = $stockAfter;
                $variant->save();

                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'type' => 'stock_out',
                    'quantity' => $quantity,
                    'quantity_before' => $stockBefore,
                    'quantity_after' => $stockAfter,
                    'unit_cost' => $product->cost_price ?? null,
                    'reference' => $order->order_number,
                    'notes' => empty($allocationNotes)
                        ? 'خصم مخزون بسبب طلب متجر'
                        : 'خصم مخزون بسبب طلب متجر | ' . implode('، ', $allocationNotes),
                    'user_id' => auth()->id(),
                ]);
            }

            return $order;
        });

        if ($order->payment_method === 'thawani') {
            return $this->startThawaniPayment(
                $request,
                $order
            );
        }

        if ($order->payment_method === 'bank_muscat') {
            return $this->startBankMuscatPayment(
                $request,
                $order
            );
        }

        return $this->completeCheckout($request, $order);
    }

    private function startBankMuscatPayment(
        Request $request,
        Order $order
    ) {
        if (! $this->bankMuscat->enabled()) {
            throw ValidationException::withMessages([
                'checkout' =>
                    'الدفع عبر بنك مسقط غير مفعّل حاليًا. اختر طريقة أخرى.',
            ]);
        }

        $gateway = PaymentGateway::query()->firstOrCreate(
            ['code' => 'bank_muscat'],
            [
                'name_ar' => 'بنك مسقط',
                'name_en' => 'Bank Muscat',
                'gateway_type' => 'online_gateway',
                'integration_type' => 'redirect',
                'supports_refund' => false,
                'supports_partial_refund' => false,
                'is_active' => true,
                'currency' => 'OMR',
            ]
        );

        $payment = $order->paymentTransactions()
            ->where('payment_gateway_id', $gateway->id)
            ->whereIn('status', ['pending', 'processing'])
            ->where('created_at', '>=', now()->subMinutes(25))
            ->latest()
            ->first();

        if (! $payment) {
            do {
            $transactionNumber = now()->format('ymdHis') . random_int(1000, 9999);
            } while (
                PaymentTransaction::query()
                    ->where('transaction_number', $transactionNumber)
                    ->exists()
            );

            $payment = $order->paymentTransactions()->create([
                'transaction_number' => $transactionNumber,
                'payment_gateway_id' => $gateway->id,
                'user_id' => $order->user_id,
                'type' => 'payment',
                'status' => 'processing',
                'amount' => $order->total,
                'currency' => 'OMR',
            ]);
        }

        try {
            $requestData = $this->bankMuscat->buildRequest(
                $order,
                $payment,
                $request
            );
        } catch (Throwable $exception) {
            report($exception);

            $payment->update([
                'status' => 'failed',
                'failed_at' => now(),
                'failure_code' => 'request_build_failed',
                'failure_message' => mb_substr($exception->getMessage(), 0, 500),
            ]);

            $order->update(['payment_status' => 'failed']);

            throw ValidationException::withMessages([
                'checkout' =>
                    'تعذر بدء الدفع عبر بنك مسقط. تحقق من إعدادات البوابة وحاول مجددًا.',
            ]);
        }

        $payment->update([
            'status' => 'pending',
            'external_transaction_id' => $payment->transaction_number,
            'request_payload' => $requestData['payload'],
        ]);

        $order->update(['payment_status' => 'pending']);

        return response()->view('payments.bank-muscat.redirect', [
            'gatewayUrl' => $requestData['gateway_url'],
            'accessCode' => $requestData['access_code'],
            'encRequest' => $requestData['enc_request'],
        ]);
    }

    private function startThawaniPayment(
        Request $request,
        Order $order
    ) {
        if (! $this->thawani->enabled()) {
            throw ValidationException::withMessages([
                'checkout' =>
                    'الدفع عبر ثواني غير مفعّل بعد. اختر طريقة أخرى.',
            ]);
        }

        $gateway = PaymentGateway::query()->firstOrCreate(
            ['code' => 'thawani'],
            [
                'name_ar' => 'ثواني',
                'name_en' => 'Thawani',
                'gateway_type' => 'online_gateway',
                'integration_type' => 'redirect',
                'supports_refund' => false,
                'supports_partial_refund' => false,
                'is_active' => true,
                'currency' => 'OMR',
            ]
        );

        $existingPayment = $order->paymentTransactions()
            ->where('payment_gateway_id', $gateway->id)
            ->whereIn('status', ['pending', 'processing'])
            ->whereNotNull('external_transaction_id')
            ->where('created_at', '>=', now()->subMinutes(25))
            ->latest()
            ->first();

        if ($existingPayment) {
            $sessionId = (string)
                $existingPayment->external_transaction_id;

            $checkoutBase = rtrim(
                (string) config('services.thawani.checkout_url'),
                '/'
            );

            return redirect()->away(
                $checkoutBase
                . '/pay/'
                . rawurlencode($sessionId)
                . '?key='
                . rawurlencode(
                    (string) config(
                        'services.thawani.publishable_key'
                    )
                )
            );
        }

        do {
            $transactionNumber = 'PAY-THW-'
                . now()->format('YmdHis')
                . '-'
                . random_int(1000, 9999);
        } while (
            PaymentTransaction::query()
                ->where('transaction_number', $transactionNumber)
                ->exists()
        );

        $payment = $order->paymentTransactions()->create([
            'transaction_number' => $transactionNumber,
            'payment_gateway_id' => $gateway->id,
            'user_id' => $order->user_id,
            'type' => 'payment',
            'status' => 'processing',
            'amount' => $order->total,
            'currency' => 'OMR',
        ]);

        try {
            $session = $this->thawani->createSession(
                $order,
                $transactionNumber
            );
        } catch (Throwable $exception) {
            report($exception);

            $payment->update([
                'status' => 'failed',
                'failed_at' => now(),
                'failure_code' => 'session_creation_failed',
                'failure_message' => mb_substr(
                    $exception->getMessage(),
                    0,
                    500
                ),
            ]);

            $order->update(['payment_status' => 'failed']);

            throw ValidationException::withMessages([
                'checkout' =>
                    'تعذر بدء الدفع عبر ثواني. حاول مجددًا أو اختر طريقة أخرى.',
            ]);
        }

        $payment->update([
            'status' => 'pending',
            'external_transaction_id' => $session['session_id'],
            'bank_reference' => $session['invoice'],
            'request_payload' => $session['payload'],
            'response_payload' => $session['response'],
        ]);

        $order->update(['payment_status' => 'pending']);

        return redirect()->away($session['payment_url']);
    }

    private function cartWeightKg(array $cart): float
    {
        $variantIds = collect($cart)
            ->pluck('product_variant_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->all();

        if (empty($variantIds)) {
            return 0.0;
        }

        $weights = ProductVariant::with('product')
            ->whereIn('id', $variantIds)
            ->get()
            ->keyBy('id');

        return collect($cart)->sum(function ($item) use ($weights) {
            $variant = $weights->get((int) ($item['product_variant_id'] ?? 0));
            $weight = (float) ($variant?->product?->weight ?? 0);

            return $weight * (int) ($item['quantity'] ?? 0);
        });
    }

    private function couponDiscount(
        Request $request,
        float $subtotal
    ): float {
        $couponCode = $request->session()->get(
            'coupon_code'
        );

        if (! $couponCode) {
            return 0.0;
        }

        $coupon = Coupon::query()
            ->where(
                'code',
                strtoupper(trim($couponCode))
            )
            ->first();

        if (
            ! $coupon
            || ! $coupon->isCurrentlyValid()
            || ! $coupon->meetsMinimumOrder($subtotal)
            || ! $coupon->canBeUsedBy(
                $request->user(),
                $request->input('phone'),
                $request->input('email'),
                true
            )
        ) {
            return 0.0;
        }

        return (float)
            $coupon->calculateDiscountForCart(array_values($request->session()->get('cart', []))); 
    }

    private function completeCheckout(
        Request $request,
        Order $order
    ) {
        if (
            $order->payment_method === 'transfer'
            && $order->email
            && config('bank_transfer.enabled')
        ) {
            try {
                \Illuminate\Support\Facades\Mail::to($order->email)
                    ->send(new \App\Mail\BankTransferInstructions($order));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        if (\Illuminate\Support\Facades\Cache::add('order-placed-mail-' . $order->id, 1, now()->addDay())) {
            $order->loadMissing('items');

            try {
                $adminTo = config('reservation_notify.to') ?: config('mail.from.address');
                if ($adminTo) {
                    \Illuminate\Support\Facades\Mail::to($adminTo)->send(new \App\Mail\OrderPlacedAdmin($order));
                }
            } catch (\Throwable $e) {
                report($e);
            }

            try {
                // طلبات التحويل البنكي تصلها رسالة بيانات التحويل بدل رسالة التأكيد
                if ($order->email && $order->payment_method !== 'transfer') {
                    \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderPlacedCustomer($order));
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->cartService->markRecovered($request);

        $request->session()->forget([
            'cart',
            'coupon_code',
            'checkout_token',
        ]);

        $request->session()->put(
            'last_order_id',
            $order->id
        );

        return redirect()
            ->route('orders.success')
            ->with('order_number', $order->order_number)
            ->with('order_id', $order->id);
    }

    private function normalizeOmanPhone(
        string $phone
    ): string {
        $phone = str_replace(
            ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'],
            ['0','1','2','3','4','5','6','7','8','9'],
            $phone
        );

        $phone = preg_replace('/\D+/', '', $phone) ?? '';

        if (
            strlen($phone) === 11
            && str_starts_with($phone, '968')
        ) {
            return substr($phone, 3);
        }

        return $phone;
    }
}
