<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\ProductVariant;
use App\Models\Refund;
use App\Models\ReturnPolicy;
use App\Models\ReturnRequest;
use App\Models\ReturnRequestItem;
use App\Models\StockMovement;
use App\Models\StoreCreditTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReturnService
{
    public function createRequest(
        Order $order,
        ?User $user,
        array $data,
        array $items
    ): ReturnRequest {
        return DB::transaction(function () use ($order, $user, $data, $items) {
            $policy = ReturnPolicy::query()
                ->where('is_active', true)
                ->find($data['return_policy_id'] ?? null)
                ?? ReturnPolicy::query()
                    ->where('is_active', true)
                    ->latest()
                    ->first();

            if (!$policy) {
                throw ValidationException::withMessages([
                    'return' => 'لا توجد سياسة إرجاع مفعلة.',
                ]);
            }

            do {
                $number = 'RET-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            } while (ReturnRequest::where('return_number', $number)->exists());

            $requestedAmount = 0;

            $seenOrderItems = [];

            foreach ($items as $item) {
                $orderItemId = (int) $item['order_item_id'];

                if (isset($seenOrderItems[$orderItemId])) {
                    throw ValidationException::withMessages([
                        'items' => 'لا يمكن تكرار نفس صنف الطلب داخل طلب الإرجاع.',
                    ]);
                }

                $seenOrderItems[$orderItemId] = true;

                $orderItem = $order->items()
                    ->lockForUpdate()
                    ->findOrFail($orderItemId);

                $alreadyRequested = (int) ReturnRequestItem::query()
                    ->where('order_item_id', $orderItem->id)
                    ->whereHas('returnRequest', function ($query) {
                        $query->whereNotIn('status', [
                            'rejected',
                            'cancelled',
                        ]);
                    })
                    ->sum('quantity');

                $remainingReturnable = max(
                    (int) $orderItem->quantity - $alreadyRequested,
                    0
                );

                if ((int) $item['quantity'] > $remainingReturnable) {
                    throw ValidationException::withMessages([
                        'items' => 'كمية المرتجع تتجاوز الكمية المتبقية المسموح بإرجاعها.',
                    ]);
                }

                $unit = (float) (
                    $orderItem->unit_price
                    ?? (
                        (float) $orderItem->line_total
                        / max((int) $orderItem->quantity, 1)
                    )
                );

                $requestedAmount += $unit * (int) $item['quantity'];
            }

            $request = ReturnRequest::create([
                'return_number' => $number,
                'order_id' => $order->id,
                'user_id' => $user?->id,
                'return_policy_id' => $policy->id,
                'request_type' => $data['request_type'] ?? 'refund',
                'status' => 'requested',
                'reason_code' => $data['reason_code'] ?? null,
                'customer_notes' => $data['customer_notes'] ?? null,
                'requested_amount' => round($requestedAmount, 3),
                'requested_at' => now(),
            ]);

            foreach ($items as $item) {
                $orderItem = $order->items()->findOrFail($item['order_item_id']);

                $unit = (float) (
                    $orderItem->unit_price
                    ?? (
                        (float) $orderItem->line_total
                        / max((int) $orderItem->quantity, 1)
                    )
                );

                $request->items()->create([
                    'order_item_id' => $orderItem->id,
                    'quantity' => $item['quantity'],
                    'condition' => $item['condition'] ?? 'new',
                    'reason_code' => $item['reason_code']
                        ?? ($data['reason_code'] ?? null),
                    'notes' => $item['notes'] ?? null,
                    'unit_refund_amount' => round($unit, 3),
                    'approved_refund_amount' => 0,
                ]);
            }

            return $request->load([
                'order',
                'user',
                'policy',
                'items.orderItem',
            ]);
        });
    }

    public function approve(
        ReturnRequest $returnRequest,
        array $data = []
    ): ReturnRequest {
        return DB::transaction(function () use ($returnRequest, $data) {
            $returnRequest = ReturnRequest::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($returnRequest->id);

            if (! in_array($returnRequest->status, [
                'requested',
                'under_review',
                'approved',
            ], true)) {
                throw ValidationException::withMessages([
                    'return' => 'لا يمكن تعديل اعتماد المرتجع بعد بدء الاستلام أو الاسترداد.',
                ]);
            }

            $approvedAmount = 0;

            foreach ($returnRequest->items as $item) {
                $maximumItemAmount = round(
                    (float) $item->unit_refund_amount * (int) $item->quantity,
                    3
                );

                $itemData = $data['items'][$item->id] ?? [];
                $itemAmount = array_key_exists('approved_refund_amount', $itemData)
                    ? round((float) $itemData['approved_refund_amount'], 3)
                    : $maximumItemAmount;

                if ($itemAmount < 0 || $itemAmount > $maximumItemAmount) {
                    throw ValidationException::withMessages([
                        'items' => 'قيمة الاسترداد المعتمدة لأحد الأصناف غير صالحة.',
                    ]);
                }

                $restock = (bool) ($itemData['restock'] ?? false);
                $markDamaged = (bool) ($itemData['mark_damaged'] ?? false);

                if ($restock && $markDamaged) {
                    throw ValidationException::withMessages([
                        'items' => 'لا يمكن اعتبار الصنف صالحًا للمخزون وتالفًا في الوقت نفسه.',
                    ]);
                }

                $item->update([
                    'approved_refund_amount' => $itemAmount,
                    'restock' => $restock,
                    'mark_damaged' => $markDamaged,
                ]);

                $approvedAmount += $itemAmount;
            }

            $returnRequest->update([
                'status' => 'approved',
                'approved_amount' => round($approvedAmount, 3),
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'admin_notes' => $data['admin_notes'] ?? $returnRequest->admin_notes,
            ]);

            return $returnRequest->refresh()->load('items');
        });
    }

    public function markReceived(ReturnRequest $returnRequest): ReturnRequest
    {
        return DB::transaction(function () use ($returnRequest) {
            $returnRequest = ReturnRequest::query()
                ->with('items.orderItem')
                ->lockForUpdate()
                ->findOrFail($returnRequest->id);

            if ($returnRequest->status !== 'approved') {
                throw ValidationException::withMessages([
                    'return' => 'يجب اعتماد المرتجع أولًا، ولا يمكن تسجيل الاستلام مرتين.',
                ]);
            }

            $inventory = app(InventoryStockService::class);
            $warehouse = $inventory->defaultWarehouseForUpdate();

            foreach ($returnRequest->items as $item) {
                if (! $item->restock && ! $item->mark_damaged) {
                    continue;
                }

                if ($item->restock && $item->mark_damaged) {
                    throw ValidationException::withMessages([
                        'return' => 'يوجد صنف محدد كصالح وتالف في الوقت نفسه.',
                    ]);
                }

                $variantId = (int) ($item->orderItem?->product_variant_id ?? 0);

                if ($variantId <= 0) {
                    throw ValidationException::withMessages([
                        'return' => 'تعذر ربط أحد أصناف المرتجع بخيار المنتج في المخزون.',
                    ]);
                }

                $variant = ProductVariant::query()
                    ->with('product')
                    ->lockForUpdate()
                    ->findOrFail($variantId);

                $stock = $inventory->stockForUpdate(
                    $warehouse->id,
                    $variantId
                );

                $globalBefore = (int) $variant->stock_quantity;
                $quantity = (int) $item->quantity;

                $stock->quantity = (int) $stock->quantity + $quantity;

                if ($item->mark_damaged) {
                    $stock->damaged_quantity =
                        (int) $stock->damaged_quantity + $quantity;
                }

                $stock->save();

                $globalAfter = $inventory->syncVariant($variantId);

                StockMovement::create([
                    'product_variant_id' => $variantId,
                    'type' => $item->mark_damaged
                        ? 'damaged_return'
                        : 'return_in',
                    'quantity' => $quantity,
                    'quantity_before' => $globalBefore,
                    'quantity_after' => $globalAfter,
                    'unit_cost' => $variant->product?->cost_price,
                    'reference' => $returnRequest->return_number,
                    'notes' => $item->mark_damaged
                        ? 'استلام مرتجع تالف إلى مخزون التالف'
                        : 'استلام مرتجع صالح وإعادته للمخزون',
                    'user_id' => auth()->id(),
                ]);
            }

            $returnRequest->update([
                'status' => 'received',
                'received_at' => now(),
            ]);

            return $returnRequest->refresh();
        });
    }

    public function completeStoreCredit(
        ReturnRequest $returnRequest,
        User $user,
        LoyaltyMarketingService $loyaltyService
    ): ReturnRequest {
        return DB::transaction(function () use (
            $returnRequest,
            $user,
            $loyaltyService
        ) {
            $returnRequest = ReturnRequest::query()
                ->lockForUpdate()
                ->findOrFail($returnRequest->id);

            if ($returnRequest->status !== 'received') {
                throw ValidationException::withMessages([
                    'return' => 'يجب تسجيل استلام المرتجع قبل تحويله إلى رصيد متجر.',
                ]);
            }

            $alreadyRefunded = round(
                (float) $returnRequest->refunds()
                    ->whereIn('status', ['pending', 'processing', 'completed'])
                    ->sum('amount'),
                3
            );

            $amount = round(
                max((float) $returnRequest->approved_amount - $alreadyRefunded, 0),
                3
            );

            if ($amount <= 0) {
                throw ValidationException::withMessages([
                    'return' => 'تم استرداد كامل قيمة المرتجع مسبقًا.',
                ]);
            }

            $loyaltyService->addStoreCredit(
                $user,
                $amount,
                'refund',
                $returnRequest->return_number,
                'رصيد متجر ناتج عن مرتجع'
            );

            Refund::create([
                'refund_number' => $this->nextRefundNumber(),
                'return_request_id' => $returnRequest->id,
                'payment_transaction_id' => null,
                'user_id' => $returnRequest->user_id,
                'processed_by' => auth()->id(),
                'refund_method' => 'store_credit',
                'status' => 'completed',
                'amount' => $amount,
                'currency' => 'OMR',
                'reference' => $returnRequest->return_number,
                'processed_at' => now(),
            ]);

            $returnRequest->update([
                'status' => 'store_credited',
                'completed_at' => now(),
            ]);

            return $returnRequest->refresh();
        });
    }

    public function createRefundRecord(
        ReturnRequest $returnRequest,
        string $method,
        float $amount,
        ?int $paymentTransactionId = null,
        ?string $reference = null
    ): Refund {
        return DB::transaction(function () use (
            $returnRequest,
            $method,
            $amount,
            $paymentTransactionId,
            $reference
        ) {
            $returnRequest = ReturnRequest::query()
                ->with('order')
                ->lockForUpdate()
                ->findOrFail($returnRequest->id);

            if ($returnRequest->status !== 'received') {
                throw ValidationException::withMessages([
                    'refund' => 'يجب تسجيل استلام المرتجع قبل تنفيذ الاسترداد.',
                ]);
            }

            $amount = round($amount, 3);

            if ($amount <= 0) {
                throw ValidationException::withMessages([
                    'refund' => 'قيمة الاسترداد يجب أن تكون أكبر من صفر.',
                ]);
            }

            $alreadyRefunded = round(
                (float) $returnRequest->refunds()
                    ->whereIn('status', ['pending', 'processing', 'completed'])
                    ->sum('amount'),
                3
            );

            $remaining = round(
                max((float) $returnRequest->approved_amount - $alreadyRefunded, 0),
                3
            );

            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'refund' => 'قيمة الاسترداد تتجاوز المبلغ المتبقي المسموح به.',
                ]);
            }

            if ($method === 'original_payment' && ! $paymentTransactionId) {
                throw ValidationException::withMessages([
                    'payment_transaction_id' =>
                        'اختر عملية الدفع الأصلية لتنفيذ الاسترداد عليها.',
                ]);
            }

            if ($method !== 'original_payment') {
                $paymentTransactionId = null;
            }

            if ($paymentTransactionId) {
                $transaction = PaymentTransaction::query()
                    ->lockForUpdate()
                    ->findOrFail($paymentTransactionId);

                if (
                    $transaction->payable_type !== $returnRequest->order->getMorphClass()
                    || (int) $transaction->payable_id !== (int) $returnRequest->order_id
                ) {
                    throw ValidationException::withMessages([
                        'payment_transaction_id' =>
                            'عملية الدفع المختارة لا تخص الطلب المرتبط بهذا المرتجع.',
                    ]);
                }
            }

            return Refund::create([
                'refund_number' => $this->nextRefundNumber(),
                'return_request_id' => $returnRequest->id,
                'payment_transaction_id' => $paymentTransactionId,
                'user_id' => $returnRequest->user_id,
                'processed_by' => auth()->id(),
                'refund_method' => $method,
                'status' => 'pending',
                'amount' => $amount,
                'currency' => 'OMR',
                'reference' => $reference,
            ]);
        });
    }

    private function nextRefundNumber(): string
    {
        do {
            $number = 'RFD-'
                . now()->format('YmdHis')
                . '-'
                . strtoupper(Str::random(5));
        } while (Refund::where('refund_number', $number)->exists());

        return $number;
    }

}
