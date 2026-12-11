<?php
// تركيب إشعار بريد لطلبات الحجز — يشغَّل من مجلد المشروع: php install-reservation-mail.php
$root = getcwd();
$files = [];

$files['config/reservation_notify.php'] = <<<'X'
<?php

return [
    // البريد الذي تصله طلبات الحجز. يمكن تغييره من .env: RESERVATION_NOTIFY_EMAIL=you@example.com
    'to' => env('RESERVATION_NOTIFY_EMAIL') ?: env('MAIL_FROM_ADDRESS'),
];
X;

$files['app/Mail/ReservationReceived.php'] = <<<'X'
<?php

namespace App\Mail;

use App\Models\ProductReservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class ReservationReceived extends Mailable
{
    use Queueable;

    public function __construct(public ProductReservation $reservation)
    {
    }

    public function build()
    {
        return $this
            ->subject('طلب حجز جديد ' . $this->reservation->reservation_number)
            ->view('emails.reservation-received');
    }
}
X;

$files['resources/views/emails/reservation-received.blade.php'] = <<<'X'
<!doctype html>
<html lang="ar" dir="rtl">
<body style="font-family:Tahoma,Arial,sans-serif;background:#f6f6f6;padding:20px;direction:rtl;text-align:right">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;padding:22px">
    <h2 style="margin:0 0 14px">طلب حجز جديد</h2>
    <p style="margin:4px 0"><strong>رقم الحجز:</strong> {{ $reservation->reservation_number }}</p>
    <p style="margin:4px 0"><strong>الاسم:</strong> {{ $reservation->customer_name }}</p>
    <p style="margin:4px 0"><strong>الجوال:</strong> <span dir="ltr">{{ $reservation->customer_phone }}</span></p>
    @if($reservation->customer_email)
        <p style="margin:4px 0"><strong>البريد:</strong> {{ $reservation->customer_email }}</p>
    @endif
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    @foreach($reservation->items as $item)
        <p style="margin:4px 0">
            {{ $item->product_name_ar }}
            @if($item->color_name_ar) — {{ $item->color_name_ar }} @endif
            @if($item->size) — {{ $item->size }} @endif
            <br>الكمية: {{ $item->quantity }} × {{ number_format((float) $item->unit_price, 3) }} ر.ع
            = {{ number_format((float) $item->line_total, 3) }} ر.ع
            @if($item->sku)<br><small>SKU: {{ $item->sku }}</small>@endif
        </p>
    @endforeach
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    <p style="margin:4px 0"><strong>الإجمالي:</strong> {{ number_format((float) $reservation->subtotal, 3) }} ر.ع</p>
    <p style="margin:14px 0 0">
        <a href="{{ route('admin.product-reservations.index') }}" style="background:#e11d2e;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">فتح الحجوزات في لوحة الإدارة</a>
    </p>
</div>
</body>
</html>
X;

$files['app/Mail/ReservationConfirmation.php'] = <<<'X'
<?php

namespace App\Mail;

use App\Models\ProductReservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class ReservationConfirmation extends Mailable
{
    use Queueable;

    public function __construct(public ProductReservation $reservation)
    {
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this
            ->subject('تم استلام طلب حجزك ' . $this->reservation->reservation_number . ' | ' . $brand)
            ->view('emails.reservation-confirmation', ['brand' => $brand]);
    }
}
X;

$files['resources/views/emails/reservation-confirmation.blade.php'] = <<<'X'
<!doctype html>
<html lang="ar" dir="rtl">
<body style="font-family:Tahoma,Arial,sans-serif;background:#f6f6f6;padding:20px;direction:rtl;text-align:right">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;padding:22px">
    <h2 style="margin:0 0 10px">شكرًا لك {{ $reservation->customer_name }}</h2>
    <p style="margin:0 0 14px;line-height:1.8">استلمنا طلب الحجز، وسيتواصل معك فريق {{ $brand }} قريبًا لتأكيده.</p>
    <p style="margin:4px 0"><strong>رقم الحجز:</strong> {{ $reservation->reservation_number }}</p>
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    @foreach($reservation->items as $item)
        <p style="margin:4px 0">
            {{ $item->product_name_ar }}
            @if($item->color_name_ar) — {{ $item->color_name_ar }} @endif
            @if($item->size) — {{ $item->size }} @endif
            <br>الكمية: {{ $item->quantity }} × {{ number_format((float) $item->unit_price, 3) }} ر.ع
            = {{ number_format((float) $item->line_total, 3) }} ر.ع
        </p>
    @endforeach
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    <p style="margin:4px 0"><strong>الإجمالي:</strong> {{ number_format((float) $reservation->subtotal, 3) }} ر.ع</p>
    <p style="margin:14px 0 0;color:#777;font-size:13px">هذه رسالة تأكيد استلام فقط، والحجز يُعتمد بعد تواصلنا معك.</p>
</div>
</body>
</html>
X;

foreach ($files as $rel => $content) {
    $p = "$root/$rel";
    if (file_exists($p)) { echo "• موجود مسبقًا (لم يُستبدل): $rel\n"; continue; }
    if (!is_dir(dirname($p))) mkdir(dirname($p), 0755, true);
    file_put_contents($p, $content . "\n");
    echo "✓ أُنشئ: $rel\n";
}

// patch controller
$rel = 'app/Http/Controllers/ProductReservationController.php';
$p = "$root/$rel";
if (!file_exists($p)) { echo "✗ غير موجود: $rel\n"; exit(1); }
$src = file_get_contents($p);
$crlf = str_contains($src, "\r\n");
$s = str_replace("\r\n", "\n", $src);
$find = "        return response()->json([\n            'success' => true,";
if (substr_count($s, $find) !== 1) { echo "✗ لم أجد موضع التعديل في $rel (لم يتغير شيء)\n"; exit(1); }

$adminBlock = <<<'X'
        try {
            $notifyTo = config('reservation_notify.to');
            if ($notifyTo) {
                \Illuminate\Support\Facades\Mail::to($notifyTo)->send(new \App\Mail\ReservationReceived($reservation));
            }
        } catch (\Throwable $e) {
            report($e);
        }

X;
$customerBlock = <<<'X'
        try {
            if (!empty($reservation->customer_email)) {
                \Illuminate\Support\Facades\Mail::to($reservation->customer_email)->send(new \App\Mail\ReservationConfirmation($reservation));
            }
        } catch (\Throwable $e) {
            report($e);
        }

X;

$insert = '';
if (!str_contains($s, 'ReservationReceived'))     $insert .= $adminBlock;
if (!str_contains($s, 'ReservationConfirmation')) $insert .= $customerBlock;
if ($insert === '') { echo "• سبق تعديله: $rel\n"; exit(0); }

$s = str_replace($find, $insert . $find, $s);
if (!file_exists($p . '.bak-before-reservation-mail')) copy($p, $p . '.bak-before-reservation-mail');
file_put_contents($p, $crlf ? str_replace("\n", "\r\n", $s) : $s);
echo "✓ تم: $rel\n";
