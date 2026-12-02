<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentGateway;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ThawaniPaymentService
{
    /**
     * The gateway is available to new checkouts only when its keys are
     * configured and the runtime switch in payment_gateways is open.
     * THAWANI_ENABLED remains the default until an administrator uses the
     * switch for the first time.
     */
    public function enabled(): bool
    {
        return $this->configured() && $this->isOpen();
    }

    public function configured(): bool
    {
        return filled(config('services.thawani.secret_key'))
            && filled(config('services.thawani.publishable_key'));
    }

    public function isOpen(): bool
    {
        $gateway = PaymentGateway::query()
            ->where('code', 'thawani')
            ->first();

        return $gateway
            ? (bool) $gateway->is_active
            : (bool) config('services.thawani.enabled');
    }

    public function createSession(
        Order $order,
        string $transactionNumber
    ): array {
        $this->ensureEnabled();

        $amountInBaisa = $this->amountInBaisa((float) $order->total);

        if ($amountInBaisa < 100) {
            throw new RuntimeException(
                'الحد الأدنى للدفع عبر ثواني هو 0.100 ر.ع.'
            );
        }

        $payload = [
            'client_reference_id' => $order->order_number,
            'mode' => 'payment',
            'products' => [[
                'name' => mb_substr(
                    'طلب ' . $order->order_number,
                    0,
                    40
                ),
                'quantity' => 1,
                'unit_amount' => $amountInBaisa,
            ]],
            'success_url' => route(
                'payments.thawani.success',
                ['transaction' => $transactionNumber]
            ),
            'cancel_url' => route(
                'payments.thawani.cancel',
                ['transaction' => $transactionNumber]
            ),
            'save_card_on_success' => false,
            'expire_in_minutes' => 30,
            'metadata' => [
                'order_number' => (string) $order->order_number,
                'customer_name' => trim(
                    (string) $order->first_name
                    . ' '
                    . (string) $order->last_name
                ),
                'customer_phone' => (string) $order->phone,
                'customer_email' => (string) ($order->email ?: 'not-provided'),
            ],
        ];

        $response = $this->request()->post(
            '/checkout/session',
            $payload
        );

        if (! $response->successful()) {
            throw new RuntimeException(
                'تعذر إنشاء جلسة الدفع لدى ثواني. رمز الاستجابة: '
                . $response->status()
            );
        }

        $body = $response->json();
        $sessionId = data_get($body, 'data.session_id');

        if (
            data_get($body, 'success') !== true
            || ! is_string($sessionId)
            || $sessionId === ''
        ) {
            throw new RuntimeException(
                'لم تُرجع ثواني رقم جلسة دفع صالحًا.'
            );
        }

        return [
            'payload' => $payload,
            'response' => $body,
            'session_id' => $sessionId,
            'invoice' => data_get($body, 'data.invoice'),
            'payment_url' => $this->paymentUrl($sessionId),
        ];
    }

    public function retrieveSession(string $sessionId): array
    {
        // Keep verification available for a payment that started before an
        // administrator closed the gateway. Closing only blocks new sessions.
        $this->ensureConfigured();

        $response = $this->request()->get(
            '/checkout/session/' . rawurlencode($sessionId)
        );

        if (! $response->successful()) {
            throw new RuntimeException(
                'تعذر التحقق من عملية الدفع لدى ثواني.'
            );
        }

        $body = $response->json();

        if (data_get($body, 'success') !== true) {
            throw new RuntimeException(
                'أعادت ثواني نتيجة تحقق غير ناجحة.'
            );
        }

        return $body;
    }

    public function verifyWebhook(
        string $body,
        ?string $timestamp,
        ?string $signature
    ): bool {
        $secret = (string) config(
            'services.thawani.webhook_secret'
        );

        if (
            $secret === ''
            || ! is_string($timestamp)
            || ! ctype_digit($timestamp)
            || ! is_string($signature)
            || $signature === ''
        ) {
            return false;
        }

        if (abs(now()->timestamp - (int) $timestamp) > 300) {
            return false;
        }

        $expected = hash_hmac(
            'sha256',
            $body . '-' . $timestamp,
            $secret
        );

        return hash_equals($expected, strtolower($signature));
    }

    public function amountInBaisa(float $amount): int
    {
        return (int) round($amount * 1000);
    }

    private function request(): PendingRequest
    {
        return Http::baseUrl(
            rtrim((string) config('services.thawani.api_url'), '/')
        )
            ->acceptJson()
            ->asJson()
            ->connectTimeout(8)
            ->timeout((int) config('services.thawani.timeout', 20))
            ->withHeaders([
                'thawani-api-key' => (string) config(
                    'services.thawani.secret_key'
                ),
            ]);
    }

    private function paymentUrl(string $sessionId): string
    {
        return rtrim(
            (string) config('services.thawani.checkout_url'),
            '/'
        )
            . '/pay/'
            . rawurlencode($sessionId)
            . '?key='
            . rawurlencode(
                (string) config('services.thawani.publishable_key')
            );
    }

    private function ensureEnabled(): void
    {
        if (! $this->enabled()) {
            throw new RuntimeException(
                'بوابة ثواني غير مفعلة أو مفاتيحها غير مكتملة.'
            );
        }
    }

    private function ensureConfigured(): void
    {
        if (! $this->configured()) {
            throw new RuntimeException(
                'مفاتيح بوابة ثواني غير مكتملة.'
            );
        }
    }
}
