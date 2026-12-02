<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PosSale;
use App\Models\PosSalePayment;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', 'in:pending,processing,shipped,delivered,cancelled'],
            'payment_status' => ['nullable', 'in:pending,paid,failed,refunded'],
        ]);

        [$fromUtc, $toUtc] = $this->periodBounds(
            $validated['from'] ?? null,
            $validated['to'] ?? null
        );

        $query = Order::query()->with(['user', 'items']);

        if ($fromUtc) {
            $query->where('created_at', '>=', $fromUtc);
        }
        if ($toUtc) {
            $query->where('created_at', '<=', $toUtc);
        }
        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }
        if (!empty($validated['payment_status'])) {
            $query->where('payment_status', $validated['payment_status']);
        }

        $orders = $query->latest()->get();
        $salesOrders = $orders
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', 'paid');
        $productSummary = $this->soldItemsSummary($salesOrders, collect());

        $summary = [
            'orders_count' => $orders->count(),
            'items_quantity' => $productSummary->sum('quantity'),
            'subtotal' => round((float) $salesOrders->sum('subtotal'), 3),
            'discounts' => round((float) $salesOrders->sum('discount_amount'), 3),
            'shipping' => round((float) $salesOrders->sum('shipping_fee'), 3),
            'total_sales' => round((float) $salesOrders->sum('total'), 3),
            'pending' => $orders->where('status', 'pending')->count(),
            'processing' => $orders->where('status', 'processing')->count(),
            'shipped' => $orders->where('status', 'shipped')->count(),
            'delivered' => $orders->where('status', 'delivered')->count(),
            'cancelled' => $orders->where('status', 'cancelled')->count(),
            'payment_pending' => $orders->where('payment_status', 'pending')->count(),
            'payment_paid' => $orders->where('payment_status', 'paid')->count(),
        ];

        return view('admin.reports.index', compact(
            'orders', 'summary', 'productSummary'
        ));
    }

    public function accountSummary(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $validated['from'] ?? null;
        $to = $validated['to'] ?? null;
        [$fromUtc, $toUtc] = $this->periodBounds($from, $to);

        $ordersQuery = Order::query()
            ->with('items')
            ->where('status', '!=', 'cancelled');
        if ($fromUtc) $ordersQuery->where('created_at', '>=', $fromUtc);
        if ($toUtc) $ordersQuery->where('created_at', '<=', $toUtc);
        $orders = $ordersQuery->latest()->get();

        $posQuery = PosSale::query()
            ->with(['payments', 'items'])
            ->where('status', '!=', 'voided');

        if ($fromUtc) $posQuery->where('completed_at', '>=', $fromUtc);
        if ($toUtc) $posQuery->where('completed_at', '<=', $toUtc);

        $posSales = $posQuery->orderByDesc('completed_at')->get();

        $payments = PosSalePayment::query()
            ->whereIn('pos_sale_id', $posSales->pluck('id'))
            ->get();

        $paidOrders = $orders->where('payment_status', 'paid');
        $onlineSales = round((float) $paidOrders->sum('total'), 3);
        $posGross = round((float) $posSales->sum('total'), 3);
        $posRefunds = round((float) $payments->sum('refunded_amount'), 3);
        $posNet = round(max($posGross - $posRefunds, 0), 3);

        $netPayment = static fn ($p) => max(
            (float) $p->amount - (float) $p->refunded_amount,
            0
        );

        $posCash = round((float) $payments->where('payment_method', 'cash')->sum($netPayment), 3);
        $posCard = round((float) $payments->where('payment_method', 'card')->sum($netPayment), 3);
        $posTransfer = round((float) $payments->where('payment_method', 'transfer')->sum($netPayment), 3);
        $posOther = round((float) $payments
            ->reject(fn ($p) => in_array($p->payment_method, ['cash','card','transfer'], true))
            ->sum($netPayment), 3);

        $onlineCash = round((float) $paidOrders
            ->whereIn('payment_method', ['cash','cod','cash_on_delivery'])->sum('total'), 3);
        $onlineCard = round((float) $paidOrders
            ->whereIn('payment_method', ['card','online','gateway','thawani','bank_muscat'])->sum('total'), 3);
        $onlineTransfer = round((float) $paidOrders
            ->whereIn('payment_method', ['transfer','bank_transfer'])->sum('total'), 3);

        $known = ['cash','cod','cash_on_delivery','card','online','gateway','thawani','bank_muscat','transfer','bank_transfer'];
        $onlineOther = round((float) $paidOrders
            ->reject(fn ($o) => in_array($o->payment_method, $known, true))
            ->sum('total'), 3);

        $summary = [
            'online_sales' => $onlineSales,
            'pos_gross' => $posGross,
            'refunds' => $posRefunds,
            'pos_net' => $posNet,
            'net_sales' => round($onlineSales + $posNet, 3),
            'cash' => round($posCash + $onlineCash, 3),
            'card' => round($posCard + $onlineCard, 3),
            'transfer' => round($posTransfer + $onlineTransfer, 3),
            'other' => round($posOther + $onlineOther, 3),
            'online_orders_count' => $orders->count(),
            'online_paid_count' => $paidOrders->count(),
            'pos_sales_count' => $posSales->count(),
            'operations_count' => $orders->count() + $posSales->count(),
        ];

        $activity = collect();
        $productSummary = $this->soldItemsSummary($paidOrders, $posSales);

        foreach ($orders as $order) {
            $activity->push([
                'source' => 'store',
                'number' => $order->order_number ?? ('#'.$order->id),
                'date' => $order->created_at,
                'payment_method' => $order->payment_method ?? '—',
                'payment_status' => $order->payment_status ?? '—',
                'items' => $this->orderItemsLabel($order->items),
                'amount' => (float) $order->total,
                'refund' => 0,
                'net' => $order->payment_status === 'paid' ? (float) $order->total : 0,
            ]);
        }

        foreach ($posSales as $sale) {
            $refund = round((float) $sale->payments->sum('refunded_amount'), 3);
            $activity->push([
                'source' => 'pos',
                'number' => $sale->sale_number ?? $sale->receipt_number ?? ('#'.$sale->id),
                'date' => $sale->completed_at ?? $sale->created_at,
                'payment_method' => $sale->payment_method ?? '—',
                'payment_status' => 'paid',
                'items' => $this->posItemsLabel($sale->items),
                'amount' => (float) $sale->total,
                'refund' => $refund,
                'net' => max((float) $sale->total - $refund, 0),
            ]);
        }

        $activity = $activity
            ->sortByDesc(fn ($row) => optional($row['date'])->timestamp ?? 0)
            ->values();

        return view('admin.reports.account-summary', compact(
            'summary', 'activity', 'productSummary', 'from', 'to'
        ));
    }

    private function periodBounds(?string $from, ?string $to): array
    {
        $timezone = 'Asia/Muscat';

        return [
            $from
                ? CarbonImmutable::parse($from, $timezone)->startOfDay()->utc()
                : null,
            $to
                ? CarbonImmutable::parse($to, $timezone)->endOfDay()->utc()
                : null,
        ];
    }

    private function soldItemsSummary(
        Collection $orders,
        Collection $posSales
    ): Collection {
        $rows = collect();

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $rows->push($this->itemRow(
                    'store',
                    $item->product_id,
                    $item->product_variant_id,
                    $item->product_name_ar ?: $item->product_name_en,
                    $item->sku,
                    $item->color_name_ar ?: $item->color_name_en,
                    $item->size,
                    (int) $item->quantity,
                    (float) $item->line_total
                ));
            }
        }

        foreach ($posSales as $sale) {
            foreach ($sale->items as $item) {
                $soldQuantity = max(
                    (int) $item->quantity - (int) $item->returned_quantity,
                    0
                );
                if ($soldQuantity === 0) {
                    continue;
                }

                $originalQuantity = max((int) $item->quantity, 1);
                $netTotal = round(
                    (float) $item->line_total * ($soldQuantity / $originalQuantity),
                    3
                );

                $rows->push($this->itemRow(
                    'pos',
                    $item->product_id,
                    $item->product_variant_id,
                    $item->product_name_ar ?: $item->product_name_en,
                    $item->sku,
                    $item->color_name_ar ?: $item->color_name_en,
                    $item->size,
                    $soldQuantity,
                    $netTotal
                ));
            }
        }

        return $rows
            ->groupBy('key')
            ->map(function (Collection $group) {
                $first = $group->first();

                return [
                    'name' => $first['name'],
                    'sku' => $first['sku'],
                    'variant' => $first['variant'],
                    'online_quantity' => $group->where('source', 'store')->sum('quantity'),
                    'pos_quantity' => $group->where('source', 'pos')->sum('quantity'),
                    'quantity' => $group->sum('quantity'),
                    'online_total' => round((float) $group->where('source', 'store')->sum('total'), 3),
                    'pos_total' => round((float) $group->where('source', 'pos')->sum('total'), 3),
                    'total' => round((float) $group->sum('total'), 3),
                ];
            })
            ->sortByDesc('quantity')
            ->values();
    }

    private function itemRow(
        string $source,
        mixed $productId,
        mixed $variantId,
        ?string $name,
        ?string $sku,
        ?string $color,
        ?string $size,
        int $quantity,
        float $total
    ): array {
        $name = trim((string) $name) ?: 'صنف محذوف';
        $variant = collect([$color, $size])->filter()->implode(' / ');
        $key = $variantId
            ? 'variant:' . $variantId
            : ($productId
                ? 'product:' . $productId . ':' . $variant
                : 'text:' . mb_strtolower($sku ?: $name . ':' . $variant));

        return compact(
            'key', 'source', 'name', 'sku', 'variant', 'quantity', 'total'
        );
    }

    private function orderItemsLabel(Collection $items): string
    {
        return $items->map(fn ($item) => sprintf(
            '%s × %d%s',
            $item->product_name_ar ?: ($item->product_name_en ?: 'صنف محذوف'),
            (int) $item->quantity,
            collect([$item->color_name_ar ?: $item->color_name_en, $item->size])
                ->filter()->isNotEmpty()
                ? ' (' . collect([$item->color_name_ar ?: $item->color_name_en, $item->size])
                    ->filter()->implode(' / ') . ')'
                : ''
        ))->implode('، ');
    }

    private function posItemsLabel(Collection $items): string
    {
        return $items->map(function ($item) {
            $quantity = max(
                (int) $item->quantity - (int) $item->returned_quantity,
                0
            );

            return $quantity > 0 ? sprintf(
                '%s × %d%s',
                $item->product_name_ar ?: ($item->product_name_en ?: 'صنف محذوف'),
                $quantity,
                collect([$item->color_name_ar ?: $item->color_name_en, $item->size])
                    ->filter()->isNotEmpty()
                    ? ' (' . collect([$item->color_name_ar ?: $item->color_name_en, $item->size])
                        ->filter()->implode(' / ') . ')'
                    : ''
            ) : null;
        })->filter()->implode('، ');
    }
}
