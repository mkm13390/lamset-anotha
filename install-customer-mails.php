<?php
// تركيب رسائل البريد: ترحيب بالتسجيل، تأكيد الطلب (للزبونة وللإدارة)، تحديث حالة الطلب، تحديث حالة الحجز.
// يشغَّل من مجلد المشروع: php install-customer-mails.php
$root = getcwd();

/* ───────────── 1) ملفات جديدة ───────────── */
$new = [];

$new['app/Mail/WelcomeCustomer.php'] = <<<'FILE_A'
<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class WelcomeCustomer extends Mailable
{
    use Queueable;

    public function __construct(public User $user)
    {
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this->subject('أهلًا بك في ' . $brand)
            ->view('emails.welcome-customer', ['brand' => $brand]);
    }
}
FILE_A;

$new['app/Mail/OrderPlacedCustomer.php'] = <<<'FILE_A'
<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class OrderPlacedCustomer extends Mailable
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this->subject('تم استلام طلبك ' . $this->order->order_number . ' | ' . $brand)
            ->view('emails.order-placed-customer', ['brand' => $brand]);
    }
}
FILE_A;

$new['app/Mail/OrderPlacedAdmin.php'] = <<<'FILE_A'
<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class OrderPlacedAdmin extends Mailable
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function build()
    {
        return $this->subject('طلب جديد ' . $this->order->order_number)
            ->view('emails.order-placed-admin');
    }
}
FILE_A;

$new['app/Mail/OrderStatusChanged.php'] = <<<'FILE_A'
<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class OrderStatusChanged extends Mailable
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public static function label(?string $status): string
    {
        return match ($status) {
            'pending' => 'قيد المراجعة',
            'processing' => 'قيد التجهيز',
            'shipped' => 'تم الشحن',
            'delivered' => 'تم التسليم',
            'cancelled' => 'ملغي',
            default => (string) $status,
        };
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this->subject('تحديث طلبك ' . $this->order->order_number . ': ' . self::label($this->order->status))
            ->view('emails.order-status-changed', [
                'brand' => $brand,
                'statusLabel' => self::label($this->order->status),
            ]);
    }
}
FILE_A;

$new['app/Mail/ReservationStatusChanged.php'] = <<<'FILE_A'
<?php

namespace App\Mail;

use App\Models\ProductReservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class ReservationStatusChanged extends Mailable
{
    use Queueable;

    public function __construct(public ProductReservation $reservation)
    {
    }

    public static function label(?string $status): string
    {
        return match ($status) {
            'pending_approval' => 'قيد المراجعة',
            'approved' => 'تمت الموافقة على الحجز',
            'cancelled' => 'تم إلغاء الحجز',
            default => (string) $status,
        };
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this->subject('تحديث حجزك ' . $this->reservation->reservation_number . ': ' . self::label($this->reservation->status))
            ->view('emails.reservation-status-changed', [
                'brand' => $brand,
                'statusLabel' => self::label($this->reservation->status),
            ]);
    }
}
FILE_A;

$wrapTop = '<!doctype html>
<html lang="ar" dir="rtl">
<body style="font-family:Tahoma,Arial,sans-serif;background:#f6f6f6;padding:20px;direction:rtl;text-align:right">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;padding:22px">';
$wrapBot = '</div>
</body>
</html>';

$new['resources/views/emails/welcome-customer.blade.php'] = $wrapTop . <<<'FILE_A'

    <h2 style="margin:0 0 10px">أهلًا {{ $user->name }} 🌸</h2>
    <p style="margin:0 0 14px;line-height:1.8">تم إنشاء حسابك في {{ $brand }}. يمكنك الآن متابعة طلباتك وحفظ مفضلتك وإتمام الشراء بسرعة.</p>
    <p style="margin:14px 0 0">
        <a href="{{ url('/products') }}" style="background:#e11d2e;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">تصفحي المنتجات</a>
    </p>

FILE_A . $wrapBot;

$new['resources/views/emails/_order-items.blade.php'] = <<<'FILE_A'
@foreach($order->items as $item)
    <p style="margin:4px 0">
        {{ $item->product_name_ar }}
        @if($item->color_name_ar) — {{ $item->color_name_ar }} @endif
        @if($item->size) — {{ $item->size }} @endif
        <br>الكمية: {{ $item->quantity }} × {{ number_format((float) $item->unit_price, 3) }} ر.ع
        = {{ number_format((float) $item->line_total, 3) }} ر.ع
    </p>
@endforeach
<hr style="border:0;border-top:1px solid #eee;margin:14px 0">
<p style="margin:4px 0">المجموع: {{ number_format((float) $order->subtotal, 3) }} ر.ع</p>
@if((float) $order->discount_amount > 0)
    <p style="margin:4px 0">الخصم: -{{ number_format((float) $order->discount_amount, 3) }} ر.ع</p>
@endif
<p style="margin:4px 0">الشحن: {{ number_format((float) $order->shipping_fee, 3) }} ر.ع</p>
<p style="margin:4px 0"><strong>الإجمالي: {{ number_format((float) $order->total, 3) }} ر.ع</strong></p>
FILE_A;

$new['resources/views/emails/order-placed-customer.blade.php'] = $wrapTop . <<<'FILE_A'

    <h2 style="margin:0 0 10px">شكرًا لك {{ $order->first_name }}</h2>
    <p style="margin:0 0 14px;line-height:1.8">استلمنا طلبك في {{ $brand }} وسنبدأ بتجهيزه. سنرسل لك رسالة عند تغيّر حالته.</p>
    <p style="margin:4px 0"><strong>رقم الطلب:</strong> {{ $order->order_number }}</p>
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    @include('emails._order-items', ['order' => $order])
    <p style="margin:14px 0 0;color:#777;font-size:13px">تتبّعي طلبك من صفحة <a href="{{ route('orders.public.track') }}">تتبع الطلب</a>.</p>

FILE_A . $wrapBot;

$new['resources/views/emails/order-placed-admin.blade.php'] = $wrapTop . <<<'FILE_A'

    <h2 style="margin:0 0 14px">طلب جديد</h2>
    <p style="margin:4px 0"><strong>رقم الطلب:</strong> {{ $order->order_number }}</p>
    <p style="margin:4px 0"><strong>الاسم:</strong> {{ $order->first_name }} {{ $order->last_name }}</p>
    <p style="margin:4px 0"><strong>الجوال:</strong> <span dir="ltr">{{ $order->phone }}</span></p>
    @if($order->email)<p style="margin:4px 0"><strong>البريد:</strong> {{ $order->email }}</p>@endif
    <p style="margin:4px 0"><strong>التوصيل:</strong> {{ $order->governorate }} {{ $order->wilayat }}</p>
    @if($order->address)<p style="margin:4px 0"><strong>العنوان:</strong> {{ $order->address }}</p>@endif
    <p style="margin:4px 0"><strong>الدفع:</strong> {{ $order->payment_method }}</p>
    @if($order->notes)<p style="margin:4px 0"><strong>ملاحظات:</strong> {{ $order->notes }}</p>@endif
    <hr style="border:0;border-top:1px solid #eee;margin:14px 0">
    @include('emails._order-items', ['order' => $order])
    <p style="margin:14px 0 0">
        <a href="{{ route('admin.orders.index') }}" style="background:#e11d2e;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">فتح الطلبات</a>
    </p>

FILE_A . $wrapBot;

$new['resources/views/emails/order-status-changed.blade.php'] = $wrapTop . <<<'FILE_A'

    <h2 style="margin:0 0 10px">تحديث على طلبك</h2>
    <p style="margin:0 0 6px">رقم الطلب: <strong>{{ $order->order_number }}</strong></p>
    <p style="margin:0 0 14px;font-size:18px">الحالة الآن: <strong>{{ $statusLabel }}</strong></p>
    <p style="margin:14px 0 0;color:#777;font-size:13px">شكرًا لاختيارك {{ $brand }}. تتبّعي طلبك من <a href="{{ route('orders.public.track') }}">هنا</a>.</p>

FILE_A . $wrapBot;

$new['resources/views/emails/reservation-status-changed.blade.php'] = $wrapTop . <<<'FILE_A'

    <h2 style="margin:0 0 10px">تحديث على حجزك</h2>
    <p style="margin:0 0 6px">رقم الحجز: <strong>{{ $reservation->reservation_number }}</strong></p>
    <p style="margin:0 0 14px;font-size:18px">الحالة الآن: <strong>{{ $statusLabel }}</strong></p>
    @foreach($reservation->items as $item)
        <p style="margin:4px 0">{{ $item->product_name_ar }} @if($item->color_name_ar) — {{ $item->color_name_ar }} @endif @if($item->size) — {{ $item->size }} @endif × {{ $item->quantity }}</p>
    @endforeach
    <p style="margin:14px 0 0;color:#777;font-size:13px">لأي استفسار تواصلي معنا في {{ $brand }}.</p>

FILE_A . $wrapBot;

/* ───────────── 2) تعديلات على ملفات موجودة ───────────── */
$mailer = '\\Illuminate\\Support\\Facades\\Mail';

$patches = [];

$patches['app/Http/Controllers/AuthController.php'] = [
    'done' => 'WelcomeCustomer',
    'steps' => [[
        'find' => "        Auth::login(\$user);\n",
        'put'  => "        try {\n            if (!empty(\$user->email)) {\n                $mailer::to(\$user->email)->send(new \\App\\Mail\\WelcomeCustomer(\$user));\n            }\n        } catch (\\Throwable \$e) {\n            report(\$e);\n        }\n\n        Auth::login(\$user);\n",
    ]],
];

$patches['app/Http/Controllers/SocialAuthController.php'] = [
    'done' => 'WelcomeCustomer',
    'steps' => [
        [
            'find' => "            \$user = DB::transaction(function () use (\$provider, \$providerId, \$email, \$name, \$avatar) {",
            'put'  => "            \$isNewUser = false;\n            \$user = DB::transaction(function () use (\$provider, \$providerId, \$email, \$name, \$avatar, &\$isNewUser) {",
        ],
        [
            'find' => "                    \$user->email_verified_at = now();\n                    \$user->save();\n",
            'put'  => "                    \$user->email_verified_at = now();\n                    \$user->save();\n                    \$isNewUser = true;\n",
        ],
        [
            'find' => "            Auth::login(\$user, true);\n",
            'put'  => "            if (\$isNewUser && !empty(\$user->email)) {\n                try {\n                    $mailer::to(\$user->email)->send(new \\App\\Mail\\WelcomeCustomer(\$user));\n                } catch (\\Throwable \$mailError) {\n                    report(\$mailError);\n                }\n            }\n\n            Auth::login(\$user, true);\n",
        ],
    ],
];

$patches['app/Http/Controllers/CheckoutController.php'] = [
    'done' => 'OrderPlacedAdmin',
    'steps' => [[
        'find' => "        \$this->cartService->markRecovered(\$request);\n",
        'put'  => <<<'BLK'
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

BLK,
    ]],
];

$patches['app/Http/Controllers/Admin/OrderController.php'] = [
    'done' => 'OrderStatusChanged',
    'steps' => [
        [
            'find' => "        DB::transaction(function () use (\$validated, \$order) {\n            /** @var Order \$lockedOrder */",
            'put'  => "        \$oldStatus = \$order->status;\n\n        DB::transaction(function () use (\$validated, \$order) {\n            /** @var Order \$lockedOrder */",
        ],
        [
            'find' => "        return redirect()\n            ->route('admin.orders.index')\n            ->with('success', 'تم تحديث حالة الطلب بنجاح.');",
            'put'  => <<<'BLK'
        try {
            $order->refresh();
            if ($order->status !== $oldStatus && $order->email) {
                \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderStatusChanged($order));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'تم تحديث حالة الطلب بنجاح.');
BLK,
        ],
    ],
];

$patches['app/Http/Controllers/Admin/ProductReservationController.php'] = [
    'done' => 'ReservationStatusChanged',
    'steps' => [
        [
            'find' => "        DB::transaction(function () use (\$reservation, \$validated) {\n            \$locked = ProductReservation::query()\n                ->with('items')",
            'put'  => "        \$oldStatus = \$reservation->status;\n\n        DB::transaction(function () use (\$reservation, \$validated) {\n            \$locked = ProductReservation::query()\n                ->with('items')",
        ],
        [
            'find' => "        return redirect()->route('admin.product-reservations.index', \$request->query())\n            ->with('success', 'تم تحديث حالة الحجز بنجاح.');",
            'put'  => <<<'BLK'
        try {
            $reservation->refresh()->load('items');
            if ($reservation->status !== $oldStatus && $reservation->customer_email) {
                \Illuminate\Support\Facades\Mail::to($reservation->customer_email)->send(new \App\Mail\ReservationStatusChanged($reservation));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('admin.product-reservations.index', $request->query())
            ->with('success', 'تم تحديث حالة الحجز بنجاح.');
BLK,
        ],
    ],
];

/* ───────────── تنفيذ ───────────── */
foreach ($new as $rel => $content) {
    $p = "$root/$rel";
    if (file_exists($p)) { echo "• موجود مسبقًا: $rel\n"; continue; }
    if (!is_dir(dirname($p))) mkdir(dirname($p), 0755, true);
    file_put_contents($p, $content . "\n");
    echo "✓ أُنشئ: $rel\n";
}

foreach ($patches as $rel => $job) {
    $p = "$root/$rel";
    if (!file_exists($p)) { echo "✗ غير موجود: $rel\n"; continue; }
    $src = file_get_contents($p);
    if (str_contains($src, $job['done'])) { echo "• سبق تعديله: $rel\n"; continue; }
    $crlf = str_contains($src, "\r\n");
    $s = str_replace("\r\n", "\n", $src);
    $ok = true;
    foreach ($job['steps'] as $st) {
        if (substr_count($s, $st['find']) !== 1) { $ok = false; break; }
    }
    if (!$ok) { echo "✗ لم أجد موضع التعديل (لم يتغير شيء): $rel\n"; continue; }
    foreach ($job['steps'] as $st) {
        $s = str_replace($st['find'], $st['put'], $s);
    }
    copy($p, $p . '.bak-before-customer-mails');
    file_put_contents($p, $crlf ? str_replace("\n", "\r\n", $s) : $s);
    echo "✓ تم: $rel\n";
}
