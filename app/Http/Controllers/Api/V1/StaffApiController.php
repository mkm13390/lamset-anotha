<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Staff app API: orders (view + change status) and stock (read-only).
 * Status changes go through the SAME OrderController::updateStatus the admin panel uses,
 * so stock restore on cancel, the shipped/delivered cancel guard and the customer e-mail stay in one place.
 * Not included on purpose: stock edits, prices, products, POS, refunds.
 */
class StaffApiController extends Controller
{
    private function money($v): string
    {
        return number_format((float) $v, 3, '.', '');
    }

    private function orderRow(Order $o, bool $full = false): array
    {
        $row = [
            'id' => $o->id,
            'order_number' => $o->order_number,
            'status' => $o->status,
            'payment_status' => $o->payment_status,
            'payment_method' => $o->payment_method,
            'delivery_method' => $o->delivery_method,
            'customer' => trim(($o->first_name ?? '') . ' ' . ($o->last_name ?? '')),
            'phone' => $o->phone,
            'currency' => $o->currency,
            'total' => $this->money($o->total),
            'created_at' => optional($o->created_at)->toIso8601String(),
        ];

        if ($full) {
            $row += [
                'governorate' => $o->governorate,
                'wilayat' => $o->wilayat,
                'address' => $o->address,
                'notes' => $o->notes,
                'is_gift' => (bool) $o->is_gift,
                'subtotal' => $this->money($o->subtotal),
                'discount' => $this->money($o->discount_amount),
                'shipping_fee' => $this->money($o->shipping_fee),
                'items' => $o->items->map(fn ($i) => [
                    'name_ar' => $i->product_name_ar,
                    'name_en' => $i->product_name_en,
                    'sku' => $i->sku,
                    'color_ar' => $i->color_name_ar,
                    'size' => $i->size,
                    'quantity' => (int) $i->quantity,
                    'unit_price' => $this->money($i->unit_price),
                    'line_total' => $this->money($i->line_total),
                    'image' => $i->image ? (str_starts_with($i->image, 'http') ? $i->image : asset('storage/' . ltrim($i->image, '/'))) : null,
                ])->values(),
            ];
        }

        return $row;
    }

    public function orders(Request $request): JsonResponse
    {
        $v = $request->validate([
            'status' => ['nullable', 'in:pending,processing,shipped,delivered,cancelled'],
            'q' => ['nullable', 'string', 'max:60'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $q = Order::query()->latest('id');
        if (!empty($v['status'])) {
            $q->where('status', $v['status']);
        }
        if (!empty($v['q'])) {
            $term = '%' . addcslashes($v['q'], '%_\\') . '%';
            $q->where(fn ($w) => $w->where('order_number', 'like', $term)->orWhere('phone', 'like', $term)->orWhere('first_name', 'like', $term)->orWhere('last_name', 'like', $term));
        }

        $p = $q->paginate(20);

        return response()->json([
            'ok' => true,
            'orders' => collect($p->items())->map(fn ($o) => $this->orderRow($o))->values(),
            'page' => $p->currentPage(),
            'last_page' => $p->lastPage(),
            'total' => $p->total(),
            'counts' => Order::query()->selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function order(int $id): JsonResponse
    {
        $o = Order::with('items')->find($id);

        return $o
            ? response()->json(['ok' => true, 'order' => $this->orderRow($o, true)])
            : response()->json(['ok' => false, 'message' => 'not_found'], 404);
    }

    public function setStatus(Request $request, int $id): JsonResponse
    {
        $order = Order::find($id);
        if (!$order) {
            return response()->json(['ok' => false, 'message' => 'not_found'], 404);
        }

        // validation errors (invalid status, cancelling a shipped order) become a 422 JSON via the framework
        app(OrderController::class)->updateStatus($request, $order);

        return response()->json(['ok' => true, 'order' => $this->orderRow($order->fresh('items'), true)]);
    }

    public function stock(Request $request): JsonResponse
    {
        $v = $request->validate(['q' => ['nullable', 'string', 'max:60'], 'page' => ['nullable', 'integer', 'min:1']]);

        $q = Product::query()->where('is_active', true)->with(['variants' => fn ($w) => $w->where('is_active', true)->orderBy('sort_order')])->orderBy('id', 'desc');
        if (!empty($v['q'])) {
            $term = '%' . addcslashes($v['q'], '%_\\') . '%';
            $q->where(fn ($w) => $w->where('name_ar', 'like', $term)->orWhere('name_en', 'like', $term));
        }
        $p = $q->paginate(30);

        return response()->json([
            'ok' => true,
            'products' => collect($p->items())->map(fn ($pr) => [
                'id' => $pr->id,
                'name_ar' => $pr->name_ar,
                'name_en' => $pr->name_en,
                'total_stock' => (int) $pr->variants->sum('stock_quantity'),
                'variants' => $pr->variants->map(fn ($x) => [
                    'id' => $x->id,
                    'sku' => $x->sku,
                    'color_ar' => $x->color_name_ar,
                    'size' => $x->size,
                    'stock' => (int) $x->stock_quantity,
                ])->values(),
            ])->values(),
            'page' => $p->currentPage(),
            'last_page' => $p->lastPage(),
        ]);
    }
}
