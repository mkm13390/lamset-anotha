<?php
// تشغيل من مجلد المشروع:  php patch-bank-transfer.php
// يعدّل 3 ملفات بعد أخذ نسخة احتياطية، ويتوقف بدون أي تغيير إذا لم يجد المكان المتوقع.

$base = getcwd();
$jobs = [
    'resources/views/checkout/index.blade.php' => [
        'done'   => 'bank-transfer-info',
        'marker' => '<div class="gift-box">',
        'mode'   => 'before',
        'add'    => <<<'HTML'
@if(config('bank_transfer.enabled'))
<div id="bank-transfer-info" hidden style="margin-top:14px">
    @include('partials.bank-transfer-box')
    <p style="margin:8px 0 0;font-size:.9em;opacity:.8">سنرسل لكِ بيانات التحويل مع رقم الطلب والمبلغ على بريدك الإلكتروني بعد إتمام الطلب، لذا البريد الإلكتروني مطلوب عند اختيار التحويل البنكي.</p>
</div>
<script>
(function(){var box=document.getElementById('bank-transfer-info');if(!box)return;var form=box.closest('form');if(!form)return;var email=form.querySelector('[name="email"]');function sync(){var r=form.querySelector('[name="payment"]:checked');var on=!!r&&r.value==='transfer';box.hidden=!on;if(email){email.required=on;}}form.addEventListener('change',sync);sync();})();
</script>
@endif

HTML,
    ],
    'resources/views/orders/success.blade.php' => [
        'done'   => 'bank-transfer-box',
        'marker' => '@if($order->is_gift)',
        'mode'   => 'before',
        'add'    => <<<'HTML'
@if($order->payment_method === 'transfer' && config('bank_transfer.enabled'))
<div style="margin:16px 0">@include('partials.bank-transfer-box', ['btOrder' => $order])</div>
@endif

HTML,
    ],
    'app/Http/Controllers/CheckoutController.php' => [
        'done'   => 'BankTransferInstructions',
        'steps'  => [
            [
                'marker'  => "'email' => ['nullable', 'email', 'max:255'],",
                'replace' => "'email' => ['required_if:payment,transfer', 'nullable', 'email', 'max:255'],",
            ],
            [
                'marker' => '        $this->cartService->markRecovered($request);',
                'mode'   => 'before',
                'add'    => <<<'PHP'
        if (
            $order->payment_method === 'transfer'
            && $order->email
            && config('bank_transfer.enabled')
        ) {
            try {
                \Illuminate\Support\Facades\Mail::to($order->email)
                    ->send(new \App\Mail\BankTransferInstructions($order));
            } catch (\Throwable $e) {
                report($e);
            }
        }


PHP,
            ],
        ],
    ],
];

$results = [];
foreach ($jobs as $rel => $job) {
    $path = $base . '/' . $rel;
    if (!is_file($path)) { $results[] = "✗ غير موجود: $rel"; continue; }
    $src = file_get_contents($path);
    if (str_contains($src, $job['done'])) { $results[] = "• سبق تعديله: $rel"; continue; }
    $crlf = str_contains($src, "\r\n");
    $s = str_replace("\r\n", "\n", $src);
    $steps = $job['steps'] ?? [$job];
    $ok = true;
    foreach ($steps as $st) {
        if (substr_count($s, $st['marker']) !== 1) { $ok = false; $results[] = "✗ لم أجد المكان المتوقع (مرة واحدة) في: $rel -> " . $st['marker']; break; }
        if (isset($st['replace'])) {
            $s = str_replace($st['marker'], $st['replace'], $s);
        } else {
            $s = str_replace($st['marker'], $st['add'] . $st['marker'], $s);
        }
    }
    if (!$ok) continue;
    copy($path, $path . '.bak-before-bank-transfer');
    file_put_contents($path, $crlf ? str_replace("\n", "\r\n", $s) : $s);
    $results[] = "✓ تم: $rel";
}
echo implode("\n", $results), "\n";
