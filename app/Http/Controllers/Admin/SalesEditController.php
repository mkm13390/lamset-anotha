<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PosSale;
use App\Services\ActivityLogService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SalesEditController extends Controller
{
    public function __construct(private readonly ActivityLogService $activity)
    {
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('order_number', 'like', "%{$q}%")
                        ->orWhere('first_name', 'like', "%{$q}%")
                        ->orWhere('last_name', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->latest('id')
            ->limit(40)
            ->get();

        $sales = PosSale::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('sale_number', 'like', "%{$q}%")
                        ->orWhere('receipt_number', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%")
                        ->orWhere('customer_phone', 'like', "%{$q}%");
                });
            })
            ->latest('id')
            ->limit(40)
            ->get();

        return view('admin.sales-edit.index', compact('orders', 'sales', 'q'));
    }

    /* ------------------------------ طلبات المتجر ------------------------------ */

    public function editOrder(Order $order): View
    {
        $paymentStatuses = Order::query()
            ->whereNotNull('payment_status')
            ->distinct()
            ->pluck('payment_status')
            ->merge(['pending', 'paid', 'failed', 'refunded'])
            ->unique()
            ->values();

        return view('admin.sales-edit.order', compact('order', 'paymentStatuses'));
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'governorate' => ['nullable', 'string', 'max:100'],
            'wilayat' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'payment_status' => ['required', 'string', 'max:30'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'shipping_fee' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['required', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'created_at' => ['required', 'date'],
            'paid_at' => ['nullable', 'date'],
        ]);

        $data['created_at'] = Carbon::parse($data['created_at']);
        $data['paid_at'] = ! empty($data['paid_at']) ? Carbon::parse($data['paid_at']) : null;

        $changes = $this->diff($order, $data);

        if (! $changes['new']) {
            return back()->with('status', 'لا توجد تغييرات للحفظ.');
        }

        DB::transaction(function () use ($order, $data, $changes) {
            $order->forceFill($data)->save();

            $this->activity->record(
                'sales.order.updated',
                'sales',
                $order,
                $changes['old'],
                $changes['new']
            );
        });

        return back()->with('status', 'تم حفظ تعديلات الطلب وتسجيلها في سجل النشاط.');
    }

    /* ------------------------------ مبيعات نقطة البيع ------------------------------ */

    public function editSale(PosSale $sale): View
    {
        return view('admin.sales-edit.pos', compact('sale'));
    }

    public function updateSale(Request $request, PosSale $sale): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['required', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'cash_received' => ['required', 'numeric', 'min:0'],
            'change_due' => ['required', 'numeric', 'min:0'],
            'created_at' => ['required', 'date'],
            'completed_at' => ['nullable', 'date'],
            'sync_related' => ['nullable', 'boolean'],
        ]);

        $syncRelated = (bool) ($data['sync_related'] ?? false);
        unset($data['sync_related']);

        $data['created_at'] = Carbon::parse($data['created_at']);
        $data['completed_at'] = ! empty($data['completed_at'])
            ? Carbon::parse($data['completed_at'])
            : null;

        $oldCreatedAt = $sale->created_at ? $sale->created_at->copy() : null;
        $changes = $this->diff($sale, $data);

        if (! $changes['new']) {
            return back()->with('status', 'لا توجد تغييرات للحفظ.');
        }

        $shiftedSeconds = 0;

        DB::transaction(function () use (
            $sale,
            $data,
            $changes,
            $syncRelated,
            $oldCreatedAt,
            &$shiftedSeconds
        ) {
            $saleNumber = $sale->sale_number;

            $sale->forceFill($data)->save();

            if ($syncRelated && $oldCreatedAt && ! $oldCreatedAt->equalTo($data['created_at'])) {
                $shiftedSeconds = $data['created_at']->getTimestamp() - $oldCreatedAt->getTimestamp();

                $this->shiftRelated('pos_sale_payments', 'pos_sale_id', $sale->id, $shiftedSeconds);
                $this->shiftRelated('pos_sale_items', 'pos_sale_id', $sale->id, $shiftedSeconds);
                $this->shiftRelated('pos_audit_logs', 'pos_sale_id', $sale->id, $shiftedSeconds);
                $this->shiftRelated('cash_movements', 'reference', $saleNumber, $shiftedSeconds);
            }

            $this->activity->record(
                'sales.pos.updated',
                'sales',
                $sale,
                $changes['old'],
                $changes['new'],
                ['related_dates_shifted_seconds' => $shiftedSeconds]
            );
        });

        return back()->with('status', 'تم حفظ تعديلات البيع وتسجيلها في سجل النشاط.');
    }

    /* ------------------------------ مساعدات ------------------------------ */

    /**
     * يقارن القيم الجديدة بالحالية ويعيد الحقول التي تغيّرت فقط.
     */
    private function diff($model, array $data): array
    {
        $old = [];
        $new = [];

        foreach ($data as $key => $value) {
            $current = $model->{$key};

            $a = $this->normalize($current, $key);
            $b = $this->normalize($value, $key);

            if ($a !== $b) {
                $old[$key] = $a;
                $new[$key] = $b;
            }
        }

        return ['old' => $old, 'new' => $new];
    }

    private const DECIMALS = [
        'subtotal', 'shipping_fee', 'discount_amount',
        'total', 'cash_received', 'change_due',
    ];

    private function normalize($value, ?string $key = null)
    {
        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value)->format('Y-m-d H:i:s');
        }

        if ($key !== null && in_array($key, self::DECIMALS, true) && is_numeric($value)) {
            return number_format((float) $value, 3, '.', '');
        }

        if ($value === '' || $value === null) {
            return null;
        }

        return is_bool($value) ? (int) $value : (string) $value;
    }

    private function shiftRelated(string $table, string $column, $value, int $seconds): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        $rows = DB::table($table)->where($column, $value)->get(['id', 'created_at', 'updated_at']);

        foreach ($rows as $row) {
            $update = [];

            foreach (['created_at', 'updated_at'] as $field) {
                if ($row->{$field}) {
                    $update[$field] = Carbon::parse($row->{$field})->addSeconds($seconds);
                }
            }

            if ($update) {
                DB::table($table)->where('id', $row->id)->update($update);
            }
        }
    }
}
