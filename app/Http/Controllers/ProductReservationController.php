<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReservation;
use App\Models\ProductReservationItem;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductReservationController extends Controller
{
    /** Public storefront endpoint. Reservation management remains in the admin controller. */
    public function store(Request $request): JsonResponse
    {
        if (!config('storefront.storefront.enable_product_reservations', false)) {
            return response()->json(['message' => 'حجز المنتجات غير متاح حالياً.'], 403);
        }

        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'customer_name' => ['required', 'string', 'max:200'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:255'],
        ], [
            'customer_name.required' => 'يرجى إدخال الاسم.',
            'customer_phone.required' => 'يرجى إدخال رقم الجوال.',
            'quantity.min' => 'الكمية يجب أن تكون قطعة واحدة على الأقل.',
        ]);

        $product = Product::query()->where('is_active', true)->findOrFail($data['product_id']);
        $variant = null;

        if (!empty($data['product_variant_id'])) {
            $variant = ProductVariant::query()
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->find($data['product_variant_id']);

            if (!$variant) {
                throw ValidationException::withMessages([
                    'product_variant_id' => 'الخيار المحدد غير متاح لهذا المنتج.',
                ]);
            }

            if ((int) $variant->stock_quantity < (int) $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'الكمية المطلوبة أكبر من المخزون المتاح لهذا الخيار.',
                ]);
            }

            // Read the effective storefront price (including an active scheduled sale).
            $unitPrice = (float) $variant->price;
        } else {
            if ($product->variants()->where('is_active', true)->exists()) {
                throw ValidationException::withMessages([
                    'product_variant_id' => 'يرجى اختيار اللون والمقاس أولاً.',
                ]);
            }
            $unitPrice = (float) $product->price;
        }

        if ($unitPrice <= 0) {
            throw ValidationException::withMessages([
                'product_id' => 'لا يمكن حجز هذا المنتج حالياً.',
            ]);
        }

        $quantity = (int) $data['quantity'];
        $lineTotal = round($unitPrice * $quantity, 3);

        $reservation = DB::transaction(function () use ($data, $product, $variant, $unitPrice, $quantity, $lineTotal) {
            $reservation = ProductReservation::create([
                'reservation_number' => 'RES-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5)),
                'user_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'subtotal' => $lineTotal,
                'deposit_amount' => 0,
                'deposit_paid' => 0,
                'remaining_amount' => $lineTotal,
                'currency' => 'OMR',
                'status' => 'pending_approval',
                'payment_status' => 'unpaid',
            ]);

            $image = $variant?->image;
            if (!$image) {
                $image = $product->images()->orderByDesc('is_primary')->orderBy('sort_order')->value('image');
            }

            ProductReservationItem::create([
                'product_reservation_id' => $reservation->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'product_name_ar' => $product->name_ar,
                'product_name_en' => $product->name_en,
                'sku' => $variant?->sku ?? $product->sku,
                'color_name_ar' => $variant?->color_name_ar,
                'color_name_en' => $variant?->color_name_en,
                'size' => $variant?->size,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'image' => $image,
            ]);

            \App\Models\ProductReservationEvent::create([
                'product_reservation_id' => $reservation->id,
                'user_id' => auth()->id(),
                'event_type' => 'reservation_created',
                'new_value' => 'pending_approval',
                'description' => 'تم استلام طلب الحجز من المتجر.',
            ]);

            return $reservation->load('items');
        });

        try {
            $notifyTo = config('reservation_notify.to');
            if ($notifyTo) {
                \Illuminate\Support\Facades\Mail::to($notifyTo)->send(new \App\Mail\ReservationReceived($reservation));
            }
        } catch (\Throwable $e) {
            report($e);
        }
        try {
            if (!empty($reservation->customer_email)) {
                \Illuminate\Support\Facades\Mail::to($reservation->customer_email)->send(new \App\Mail\ReservationConfirmation($reservation));
            }
        } catch (\Throwable $e) {
            report($e);
        }
        return response()->json([
            'success' => true,
            'message' => 'تم استلام طلب الحجز، وسيتم التواصل معك لتأكيده.',
            'reservation_number' => $reservation->reservation_number,
        ], 201);
    }
}
