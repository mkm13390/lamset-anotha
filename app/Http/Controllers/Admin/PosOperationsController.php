<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PosHeldSale;
use App\Models\PosSale;
use App\Models\PosShift;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\PosCashDrawerService;
use App\Services\PosHeldSaleService;
use App\Services\PosReceiptService;
use App\Services\PosReturnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PosOperationsController extends Controller
{
    public function __construct(
        private readonly PosHeldSaleService $heldSaleService,
        private readonly PosReturnService $returnService,
        private readonly PosReceiptService $receiptService,
        private readonly PosCashDrawerService $cashDrawerService,
    ) {
    }

    /**
     * بحث سريع عن العملاء من داخل POS.
     */
    public function customers(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $q = trim((string) ($validated['q'] ?? ''));
        $limit = (int) ($validated['limit'] ?? 15);

        $customers = User::query()
            ->where('role', 'customer')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%' . $q . '%')
                        ->orWhere('phone', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%');
                });
            })
            ->orderBy('name')
            ->limit($limit)
            ->get([
                'id',
                'name',
                'phone',
                'email',
            ]);

        return response()->json([
            'ok' => true,
            'customers' => $customers,
        ]);
    }

    /**
     * آخر المبيعات للكاشير الحالي.
     */
    public function salesHistory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $q = trim((string) ($validated['q'] ?? ''));
        $limit = (int) ($validated['limit'] ?? 30);

        $sales = PosSale::query()
            ->with([
                'payments:id,pos_sale_id,payment_method,amount,reference',
                'items:id,pos_sale_id,product_variant_id,quantity,returned_quantity,unit_price,line_discount,line_total',
            ])
            ->where('user_id', auth()->id())
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('sale_number', 'like', '%' . $q . '%')
                        ->orWhere('receipt_number', 'like', '%' . $q . '%')
                        ->orWhere('customer_name', 'like', '%' . $q . '%')
                        ->orWhere('customer_phone', 'like', '%' . $q . '%');
                });
            })
            ->latest('id')
            ->limit($limit)
            ->get();

        return response()->json([
            'ok' => true,
            'sales' => $sales,
        ]);
    }

    /**
     * قائمة الفواتير المعلقة للكاشير الحالي.
     */
    public function heldSales(): JsonResponse
    {
        $heldSales = PosHeldSale::query()
            ->with([
                'items.variant.product',
            ])
            ->where('user_id', auth()->id())
            ->latest('held_at')
            ->limit(100)
            ->get();

        return response()->json([
            'ok' => true,
            'held_sales' => $heldSales,
        ]);
    }

    /**
     * تعليق الفاتورة الحالية.
     */
    public function holdSale(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_variant_id' => [
                'required',
                'integer',
                'exists:product_variants,id',
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.line_discount' => ['nullable', 'numeric', 'min:0'],

            'customer_id' => ['nullable', 'integer', 'exists:users,id'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'label' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $shift = $this->currentShiftOrFail();

        $heldSale = $this->heldSaleService->hold(
            $shift,
            $validated['items'],
            [
                'customer_id' => $validated['customer_id'] ?? null,
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'discount_amount' => $validated['discount_amount'] ?? 0,
                'label' => $validated['label'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => 'تم تعليق الفاتورة بنجاح.',
            'held_sale' => $heldSale,
        ]);
    }

    /**
     * تحميل فاتورة معلقة إلى الواجهة.
     */
    public function resumeHeldSale(PosHeldSale $heldSale): JsonResponse
    {
        $heldSale = $this->heldSaleService->resume($heldSale);

        return response()->json([
            'ok' => true,
            'held_sale' => $heldSale,
        ]);
    }

    /**
     * حذف فاتورة معلقة.
     */
    public function deleteHeldSale(PosHeldSale $heldSale): JsonResponse
    {
        $this->heldSaleService->delete($heldSale);

        return response()->json([
            'ok' => true,
            'message' => 'تم حذف الفاتورة المعلقة.',
        ]);
    }

    /**
     * إنشاء مرتجع أو جزء من استبدال.
     */
    public function createReturn(
        Request $request,
        PosSale $sale
    ): JsonResponse {
        $this->authorizeSaleAccess($sale);
        $validated = $request->validate([
            'return_type' => [
                'required',
                'in:refund,exchange',
            ],
            'refund_method' => [
                'nullable',
                'in:cash,card,bank_transfer,store_credit,original_method,none',
            ],
            'deduction_amount' => ['nullable', 'numeric', 'min:0'],
            'reason' => ['nullable', 'string', 'max:500'],
            'reference' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:2000'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.pos_sale_item_id' => [
                'required',
                'integer',
                'exists:pos_sale_items,id',
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.stock_action' => [
                'nullable',
                'in:restock,damaged,no_stock_change',
            ],
            'items.*.reason' => ['nullable', 'string', 'max:500'],
        ]);

        $shift = $this->currentShiftOrFail();

        $return = $this->returnService->createReturn(
            $sale,
            $shift,
            $validated['items'],
            [
                'return_type' => $validated['return_type'],
                'refund_method' => $validated['refund_method'] ?? null,
                'deduction_amount' => $validated['deduction_amount'] ?? 0,
                'reason' => $validated['reason'] ?? null,
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return response()->json([
            'ok' => true,
            'message' => $validated['return_type'] === 'exchange'
                ? 'تم تسجيل أصناف الاستبدال.'
                : 'تم تنفيذ المرتجع بنجاح.',
            'return' => $return,
        ]);
    }

    /**
     * عرض الإيصال الحراري.
     */
    public function shareLink(PosSale $sale): JsonResponse
    {
        $this->authorizeSaleAccess($sale);

        $url = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'receipt.shared',
            now()->addDays(30),
            ['sale' => $sale->id]
        );

        $name = trim((string) $sale->customer_name);
        $text = ($name !== '' ? 'مرحبًا ' . $name . '،' : 'مرحبًا،') . "\n"
            . 'فاتورتك من لمسة أنوثة رقم ' . ($sale->receipt_number ?: $sale->sale_number) . ':' . "\n"
            . $url . "\n"
            . 'شكرًا لتسوقك معنا.';

        $digits = preg_replace('/^00/', '', preg_replace('/\D+/', '', (string) $sale->customer_phone));
        if (strlen($digits) === 8) {
            $digits = '968' . $digits;
        }

        return response()->json([
            'ok' => true,
            'url' => $url,
            'text' => $text,
            'whatsapp' => 'https://wa.me/' . $digits . '?text=' . rawurlencode($text),
        ]);
    }

    public function receipt(PosSale $sale): View
    {
        $this->authorizeSaleAccess($sale);
        $data = $this->receiptService->getReceiptData($sale);

        return view('admin.pos.receipt', $data);
    }

    /**
     * تسجيل طباعة/إعادة طباعة الإيصال ثم عرض بياناته.
     */
    public function printReceipt(PosSale $sale): JsonResponse
    {
        $this->authorizeSaleAccess($sale);
        $sale = $this->receiptService->markPrinted($sale);

        return response()->json([
            'ok' => true,
            'receipt_number' => $sale->receipt_number,
            'receipt_print_count' => $sale->receipt_print_count,
            'receipt_url' => route('admin.pos.receipt', $sale),
        ]);
    }

    /**
     * فتح درج النقد.
     *
     * هذا يسجل الطلب فقط. نبضة فتح الدرج الفعلية تعتمد على
     * تعريف طابعة الإيصالات/الدراور في الجهاز المحلي.
     */
    public function openDrawer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $shift = $this->currentShiftOrFail();

        $this->cashDrawerService->openDrawer(
            $shift,
            $validated['reason'] ?? null
        );

        return response()->json([
            'ok' => true,
            'message' => 'تم تسجيل طلب فتح درج النقد.',
        ]);
    }

    /**
     * Cash In.
     */
    public function cashIn(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $shift = $this->currentShiftOrFail();

        $this->cashDrawerService->cashIn(
            $shift,
            (float) $validated['amount'],
            $validated['reason'] ?? null
        );

        return response()->json([
            'ok' => true,
            'message' => 'تم تسجيل الإيداع النقدي.',
        ]);
    }

    /**
     * Cash Out.
     */
    public function cashOut(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $shift = $this->currentShiftOrFail();

        $this->cashDrawerService->cashOut(
            $shift,
            (float) $validated['amount'],
            $validated['reason'] ?? null
        );

        return response()->json([
            'ok' => true,
            'message' => 'تم تسجيل السحب النقدي.',
        ]);
    }

    /**
     * معلومات فاتورة واحدة للمرتجع/الاستبدال/السجل.
     */
    public function saleDetails(PosSale $sale): JsonResponse
    {
        $this->authorizeSaleAccess($sale);
        $sale->load([
            'items.variant.product',
            'payments',
            'returns.items',
            'user',
            'cashRegister',
        ]);

        return response()->json([
            'ok' => true,
            'sale' => $sale,
        ]);
    }

    private function authorizeSaleAccess(PosSale $sale): void
    {
        $user = auth()->user();

        if ($user?->role === 'admin') {
            return;
        }

        abort_unless(
            (int) $sale->user_id === (int) auth()->id(),
            403
        );
    }

    private function currentShiftOrFail(): PosShift
    {
        return PosShift::query()
            ->where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest('opened_at')
            ->firstOrFail();
    }

    /* ═══════════════════════════════════════════════════════
     | POS Quick Inventory
     ═══════════════════════════════════════════════════════ */

    /**
     * بحث سريع عن المتغيرات (للإضافة للمخزون من POS).
     */
    public function searchVariants(Request $request): JsonResponse
    {
        $q = trim((string) ($request->input('q', '')));

        $variants = ProductVariant::query()
            ->with('product')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('sku', 'like', '%' . $q . '%')
                        ->orWhereHas('product', function ($p) use ($q) {
                            $p->where('name_ar', 'like', '%' . $q . '%')
                                ->orWhere('name_en', 'like', '%' . $q . '%');
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        return response()->json([
            'variants' => $variants->map(fn ($v) => [
                'id'    => $v->id,
                'name'  => ($v->product->name_ar ?? 'منتج')
                    . ($v->color_name_ar ? ' — ' . $v->color_name_ar : '')
                    . ($v->size         ? ' / ' . $v->size            : ''),
                'sku'   => $v->sku,
                'stock' => (int) $v->stock_quantity,
                'price' => (float) $v->getRawOriginal('price'),
            ]),
        ]);
    }

    /**
     * إضافة منتج جديد سريع من نقطة البيع.
     */
    public function quickAddProduct(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name_ar'       => ['required', 'string', 'max:200'],
            'price'         => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'sku'           => ['nullable', 'string', 'max:100'],
            'cost_price'    => ['nullable', 'numeric', 'min:0'],
            'category_id'   => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        DB::beginTransaction();
        try {
            $baseSlug = Str::slug($data['name_ar']);
            $slug     = $baseSlug ?: 'product';
            // ضمان عدم التكرار
            $suffix = 1;
            while (Product::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $suffix++;
            }

            $product = Product::create([
                'name_ar'     => $data['name_ar'],
                'price'       => $data['price'],
                'cost_price'  => $data['cost_price'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'is_active'   => true,
                'slug'        => $slug,
            ]);

            $qty     = (int) $data['stock_quantity'];
            $variant = ProductVariant::create([
                'product_id'     => $product->id,
                'sku'            => $data['sku'] ?: null,
                'price'          => $data['price'],
                'stock_quantity' => $qty,
                'is_active'      => true,
            ]);

            if ($qty > 0) {
                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'type'               => 'in',
                    'quantity'           => $qty,
                    'quantity_before'    => 0,
                    'quantity_after'     => $qty,
                    'reference'          => 'POS Quick Add',
                    'notes'              => 'إضافة سريعة من نقطة البيع',
                    'user_id'            => auth()->id(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة المنتج بنجاح.',
                'variant' => [
                    'id'           => $variant->id,
                    'name'         => $product->name_ar,
                    'sku'          => $variant->sku ?? '',
                    'price'        => (float) $data['price'],
                    'stock_quantity' => $qty,
                    'search_text'  => mb_strtolower(
                        $product->name_ar . ' ' . ($variant->sku ?? '')
                    ),
                ],
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * إضافة مخزون لمتغير موجود من نقطة البيع.
     */
    public function quickRestock(Request $request): JsonResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity'   => ['required', 'integer', 'min:1', 'max:99999'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ]);

        $variant = ProductVariant::findOrFail($data['variant_id']);
        $before  = (int) $variant->stock_quantity;
        $after   = $before + $data['quantity'];

        DB::beginTransaction();
        try {
            $variant->update(['stock_quantity' => $after]);

            StockMovement::create([
                'product_variant_id' => $variant->id,
                'type'               => 'in',
                'quantity'           => $data['quantity'],
                'quantity_before'    => $before,
                'quantity_after'     => $after,
                'reference'          => 'POS Restock',
                'notes'              => $data['notes'] ?: 'إضافة مخزون من نقطة البيع',
                'user_id'            => auth()->id(),
            ]);

            DB::commit();

            return response()->json([
                'success'    => true,
                'message'    => 'تمت إضافة ' . $data['quantity'] . ' للمخزون.',
                'variant_id' => $variant->id,
                'new_stock'  => $after,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
