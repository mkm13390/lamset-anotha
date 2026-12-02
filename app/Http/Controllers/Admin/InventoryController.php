<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Services\InventoryStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    private int $lowStockThreshold = 5;

    public function index()
    {
        $variants = ProductVariant::with([
            'product.category',
        ])
            ->orderBy('product_id')
            ->orderBy('sku')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | إحصائيات المخزون
        |--------------------------------------------------------------------------
        */

        $units = $variants->sum(function ($variant) {
            return (int) ($variant->stock_quantity ?? 0);
        });

        $value = $variants->sum(function ($variant) {
            $quantity = (int) ($variant->stock_quantity ?? 0);

            /*
             * سعر التكلفة محفوظ حاليًا على المنتج.
             * إذا لم توجد قيمة، نحسبها صفرًا ولا نستخدم سعر البيع.
             */
            $cost = (float) ($variant->product->cost_price ?? 0);

            return $quantity * $cost;
        });

        $lowStock = $variants
            ->filter(function ($variant) {
                $quantity = (int) ($variant->stock_quantity ?? 0);

                return $quantity > 0
                    && $quantity <= $this->lowStockThreshold;
            })
            ->values();

        $outOfStock = $variants
            ->filter(function ($variant) {
                return (int) ($variant->stock_quantity ?? 0) <= 0;
            })
            ->values();

        $sellingValue = $variants->sum(function ($variant) {
            $quantity = (int) ($variant->stock_quantity ?? 0);
            $price = (float) ($variant->effective_price ?? $variant->price ?? $variant->product->price ?? 0);
            return $quantity * $price;
        });

        $stats = [
            'value' => $value,
            'selling_value' => $sellingValue,
            'expected_margin' => $sellingValue - $value,
            'units' => $units,
            'low' => $lowStock->count(),
            'out' => $outOfStock->count(),
        ];

        // Product sales analytics use order item snapshots and exclude cancelled/refunded/failed orders.
        $validSales = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', ['cancelled', 'canceled', 'refunded'])
            ->whereNotIn('orders.payment_status', ['failed', 'cancelled', 'refunded']);

        $salesByProduct = (clone $validSales)
            ->select('order_items.product_id')
            ->selectRaw('SUM(order_items.quantity) as sold_units')
            ->selectRaw('MAX(orders.created_at) as last_sold_at')
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        $productSales = $variants->groupBy('product_id')->map(function ($productVariants, $productId) use ($salesByProduct) {
            $product = $productVariants->first()->product;
            $sale = $salesByProduct->get($productId);
            return (object) [
                'product_id' => $productId,
                'name' => $product->name_ar ?? 'منتج',
                'sku' => $product->sku ?? '',
                'sold_units' => (int) ($sale->sold_units ?? 0),
                'last_sold_at' => $sale->last_sold_at ?? null,
                'stock' => (int) $productVariants->sum(fn ($variant) => (int) ($variant->stock_quantity ?? 0)),
            ];
        })->values();

        $stagnantProducts = $productSales
            ->filter(fn ($item) => $item->stock > 0 && (!$item->last_sold_at || \Illuminate\Support\Carbon::parse($item->last_sold_at)->lt(now()->subDays(60))))
            ->sortBy('last_sold_at')
            ->take(12)
            ->values();

        $bestSellers = $productSales->where('sold_units', '>', 0)->sortByDesc('sold_units')->take(8)->values();
        $slowSellers = $productSales->where('sold_units', '>', 0)->sortBy('sold_units')->take(8)->values();

        $monthlySales = collect(range(5, 0))->map(function ($monthsAgo) {
            $month = now()->startOfMonth()->subMonths($monthsAgo);
            $sales = DB::table('orders')
                ->whereNotIn('status', ['cancelled', 'canceled', 'refunded'])
                ->whereNotIn('payment_status', ['failed', 'cancelled', 'refunded'])
                ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                ->selectRaw('COALESCE(SUM(total), 0) as revenue, COUNT(*) as orders_count')
                ->first();

            return (object) [
                'label' => $month->translatedFormat('M Y'),
                'revenue' => (float) ($sales->revenue ?? 0),
                'orders' => (int) ($sales->orders_count ?? 0),
            ];
        });

        $maxMonthlyRevenue = max(1, (float) $monthlySales->max('revenue'));
        $reorderSuggestions = $lowStock->map(function ($variant) {
            $current = (int) ($variant->stock_quantity ?? 0);
            $target = $this->lowStockThreshold * 2;
            $variant->suggested_reorder = max(0, $target - $current);
            return $variant;
        });

        /*
        |--------------------------------------------------------------------------
        | أحدث حركات المخزون
        |--------------------------------------------------------------------------
        */

        $recentMovements = StockMovement::with([
            'variant.product',
        ])
            ->latest()
            ->limit(10)
            ->get();

        $movements = StockMovement::with([
            'variant.product',
        ])
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | المشتريات والموردون
        |--------------------------------------------------------------------------
        |
        | سيتم ربطهما في المرحلة التالية.
        |
        */

        $purchases = collect();
        $suppliers = collect();

        return view('admin.inventory.index', compact(
            'stats',
            'lowStock',
            'variants',
            'recentMovements',
            'movements',
            'purchases',
            'suppliers',
            'stagnantProducts',
            'bestSellers',
            'slowSellers',
            'monthlySales',
            'maxMonthlyRevenue',
            'reorderSuggestions'
        ));
    }

    public function exportExcel()
    {
        $variants = ProductVariant::with('product')->orderBy('product_id')->orderBy('sku')->get();

        return response()->streamDownload(function () use ($variants) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\\xEF\\xBB\\xBF");
            fputcsv($out, ['المنتج', 'SKU', 'اللون', 'المقاس', 'الكمية', 'تكلفة الوحدة', 'قيمة التكلفة', 'سعر البيع', 'قيمة البيع']);
            foreach ($variants as $variant) {
                $quantity = (int) ($variant->stock_quantity ?? 0);
                $cost = (float) ($variant->product->cost_price ?? 0);
                $price = (float) ($variant->effective_price ?? $variant->price ?? $variant->product->price ?? 0);
                fputcsv($out, [
                    $variant->product->name_ar ?? 'منتج',
                    $variant->sku,
                    $variant->color_name_ar,
                    $variant->size,
                    $quantity,
                    $cost,
                    $quantity * $cost,
                    $price,
                    $quantity * $price,
                ]);
            }
            fclose($out);
        }, 'inventory-report-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf()
    {
        $variants = ProductVariant::with('product')->orderBy('product_id')->orderBy('sku')->get();
        $totals = [
            'units' => $variants->sum(fn ($variant) => (int) ($variant->stock_quantity ?? 0)),
            'cost' => $variants->sum(fn ($variant) => (int) ($variant->stock_quantity ?? 0) * (float) ($variant->product->cost_price ?? 0)),
            'selling' => $variants->sum(fn ($variant) => (int) ($variant->stock_quantity ?? 0) * (float) ($variant->effective_price ?? $variant->price ?? $variant->product->price ?? 0)),
        ];

        return view('admin.inventory.export-pdf', compact('variants', 'totals'));
    }

    public function storeMovement(Request $request)
    {
        $validated = $request->validate([
            'product_variant_id' => [
                'required',
                'integer',
                'exists:product_variants,id',
            ],

            'type' => [
                'required',
                Rule::in([
                    'stock_in',
                    'stock_out',
                    'adjustment_in',
                    'adjustment_out',
                    'supplier_return',
                ]),
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'unit_cost' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'reference' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $variant = ProductVariant::query()
                ->lockForUpdate()
                ->findOrFail($validated['product_variant_id']);

            $inventory = app(InventoryStockService::class);
            $warehouse = $inventory->defaultWarehouseForUpdate();
            $stock = $inventory->stockForUpdate(
                $warehouse->id,
                $variant->id
            );

            $before = (int) $stock->quantity;
            $quantity = (int) $validated['quantity'];

            $increaseTypes = [
                'stock_in',
                'adjustment_in',
            ];

            $decreaseTypes = [
                'stock_out',
                'adjustment_out',
                'supplier_return',
            ];

            if (in_array($validated['type'], $increaseTypes, true)) {
                $after = $before + $quantity;
            } elseif (in_array($validated['type'], $decreaseTypes, true)) {
                if ($quantity > (int) $stock->available_quantity) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'quantity' => 'الكمية المطلوبة أكبر من المخزون المتاح.',
                    ]);
                }

                $after = $before - $quantity;
            } else {
                abort(422, 'نوع حركة المخزون غير صالح.');
            }

            $stock->update([
                'quantity' => $after,
            ]);

            $inventory->syncVariant($variant->id);

            StockMovement::create([
                'product_variant_id' => $variant->id,
                'type' => $validated['type'],
                'quantity' => $quantity,
                'quantity_before' => $before,
                'quantity_after' => $after,
                'unit_cost' => $validated['unit_cost'] ?? null,
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('admin.inventory.index')
            ->with('success', 'تم تحديث المخزون وتسجيل الحركة بنجاح.');
    }
}