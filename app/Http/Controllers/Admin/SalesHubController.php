<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PosSale;
use App\Services\PosReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

/**
 * صفحة المبيعات الموحدة: الطلبات عبر الموقع + مبيعات نقطة البيع.
 * من كل سجل: عرض الفاتورة، تحميلها (طباعة/حفظ PDF)، وإرسالها بواتساب.
 * روابط المشاركة موقّعة ومؤقتة (30 يومًا) ولا تتطلب تسجيل دخول.
 */
class SalesHubController extends Controller
{
    private const SHARE_DAYS = 30;

    public function __construct(private readonly PosReceiptService $receiptService)
    {
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $isAdmin = $request->user()?->role === 'admin';

        $orders = Order::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('order_number', 'like', '%' . $q . '%')
                        ->orWhere('first_name', 'like', '%' . $q . '%')
                        ->orWhere('last_name', 'like', '%' . $q . '%')
                        ->orWhere('phone', 'like', '%' . $q . '%');
                });
            })
            ->latest('id')
            ->paginate(15, ['*'], 'orders_page')
            ->withQueryString();

        $orders->getCollection()->transform(function (Order $order) {
            $name = trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? ''));
            $order->hub_name = $name !== '' ? $name : '—';
            $order->hub_number = $order->order_number;
            $order->hub_view = route('admin.sales.order-invoice', $order);
            $order->hub_download = route('admin.sales.order-invoice', ['order' => $order, 'print' => 1]);
            $order->hub_wa = $this->whatsappUrl(
                $order->phone,
                $name,
                $order->order_number,
                URL::temporarySignedRoute('invoice.shared', now()->addDays(self::SHARE_DAYS), ['order' => $order->id])
            );

            return $order;
        });

        $pos = PosSale::query()
            ->when(!$isAdmin, fn ($query) => $query->where('user_id', $request->user()->id))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('sale_number', 'like', '%' . $q . '%')
                        ->orWhere('receipt_number', 'like', '%' . $q . '%')
                        ->orWhere('customer_name', 'like', '%' . $q . '%')
                        ->orWhere('customer_phone', 'like', '%' . $q . '%');
                });
            })
            ->latest('id')
            ->paginate(15, ['*'], 'pos_page')
            ->withQueryString();

        $pos->getCollection()->transform(function (PosSale $sale) {
            $name = trim((string) $sale->customer_name);
            $sale->hub_name = $name !== '' ? $name : 'عميل نقدي';
            $sale->hub_number = $sale->receipt_number ?: $sale->sale_number;
            $sale->hub_view = route('admin.pos.receipt', $sale);
            $sale->hub_download = route('admin.pos.receipt', ['sale' => $sale, 'print' => 1]);
            $sale->hub_wa = $this->whatsappUrl(
                $sale->customer_phone,
                $name,
                $sale->receipt_number ?: $sale->sale_number,
                URL::temporarySignedRoute('receipt.shared', now()->addDays(self::SHARE_DAYS), ['sale' => $sale->id])
            );

            return $sale;
        });

        return view('admin.sales.index', [
            'orders' => $orders,
            'pos' => $pos,
            'q' => $q,
            'shareDays' => self::SHARE_DAYS,
        ]);
    }

    /** فاتورة الطلب للإدارة (مسار فاتورة العميل يمنع غير صاحب الطلب). */
    public function orderInvoice(Order $order)
    {
        return $this->invoiceView($order);
    }

    /** رابط الفاتورة الموقّع للعميل (واتساب). */
    public function sharedInvoice(Order $order)
    {
        return $this->invoiceView($order);
    }

    /** رابط الإيصال الموقّع للعميل (واتساب). */
    public function sharedReceipt(PosSale $sale)
    {
        return view('admin.pos.receipt', $this->receiptService->getReceiptData($sale));
    }

    private function invoiceView(Order $order)
    {
        $order->load(['items', 'user']);

        return view('invoices.show', [
            'order' => $order,
            'subtotal' => (float) ($order->subtotal ?? 0),
            'discountAmount' => (float) ($order->discount_amount ?? 0),
            'shippingFee' => (float) ($order->shipping_fee ?? 0),
            'total' => (float) ($order->total ?? 0),
        ]);
    }

    private function whatsappUrl(?string $phone, string $name, ?string $number, string $link): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        $digits = preg_replace('/^00/', '', $digits);

        if ($digits !== '' && strlen($digits) === 8) {
            $digits = '968' . $digits;
        }

        $hello = $name !== '' ? 'مرحبًا ' . $name . '،' : 'مرحبًا،';
        $text = $hello . "\n"
            . 'فاتورتك من لمسة أنوثة رقم ' . $number . ':' . "\n"
            . $link . "\n"
            . 'شكرًا لتسوقك معنا.';

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }
}
