<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use RuntimeException;

class BankMuscatPaymentService
{
    public function enabled(): bool
    {
        return (bool) config('services.bank_muscat.enabled')
            && filled(config('services.bank_muscat.merchant_id'))
            && filled(config('services.bank_muscat.access_code'))
            && filled(config('services.bank_muscat.working_key'))
            && filled(config('services.bank_muscat.gateway_url'));
    }

    public function buildRequest(
        Order $order,
        PaymentTransaction $payment,
        Request $request
    ): array {
        if (! $this->enabled()) {
            throw new RuntimeException('Bank Muscat payment credentials are incomplete.');
        }

        $callbackUrl = route('payments.bank_muscat.response');

        $payload = [
            // The Bank Muscat PHP kit marks TID as a compulsory request field.
            // Match the kit's millisecond timestamp format while keeping order_id
            // as the stable identifier used to reconcile the callback.
            'tid' => (string) (int) floor(microtime(true) * 1000),
            'merchant_id' => (string) config('services.bank_muscat.merchant_id'),
            'order_id' => (string) $payment->transaction_number,
            'amount' => $this->formatAmount((float) $payment->amount),
            'currency' => (string) ($payment->currency ?: 'OMR'),
            'redirect_url' => $callbackUrl,
            'cancel_url' => $callbackUrl,
            'language' => 'EN',
            'merchant_param1' => (string) $order->id,
        ];

        // Optional billing fields are included only when values are available.
        $billingName = trim(
            (string) ($order->first_name ?? '')
            . ' '
            . (string) ($order->last_name ?? '')
        );
        if ($billingName !== '') {
            $payload['billing_name'] = mb_substr($billingName, 0, 60);
        }
        if (filled($order->email ?? null)) {
            $payload['billing_email'] = mb_substr((string) $order->email, 0, 100);
        }
        if (filled($order->phone ?? null)) {
            $payload['billing_tel'] = mb_substr((string) $order->phone, 0, 20);
        }

        $merchantData = '';
        foreach ($payload as $key => $value) {
            $merchantData .= $key . '=' . urlencode((string) $value) . '&';
        }
        $merchantData = rtrim($merchantData, '&');

        return [
            'gateway_url' => (string) config('services.bank_muscat.gateway_url'),
            'access_code' => (string) config('services.bank_muscat.access_code'),
            'enc_request' => $this->encrypt(
                $merchantData,
                (string) config('services.bank_muscat.working_key')
            ),
            'payload' => $payload,
        ];
    }

    public function decryptResponse(string $encryptedResponse): string
    {
        return $this->decrypt(
            $encryptedResponse,
            (string) config('services.bank_muscat.working_key')
        );
    }

    public function formatAmount(float $amount): string
    {
        $decimals = (int) config('services.bank_muscat.amount_decimals', 3);
        if ($decimals < 0 || $decimals > 3) {
            $decimals = 3;
        }

        return number_format($amount, $decimals, '.', '');
    }

    private function encrypt(string $plainText, string $key): string
    {
        $iv = random_bytes(16);
        $tag = '';

        $cipherText = openssl_encrypt(
            $plainText,
            'AES-256-GCM',
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        if ($cipherText === false || strlen($tag) !== 16) {
            throw new RuntimeException('Unable to encrypt Bank Muscat payment request.');
        }

        return bin2hex($iv) . bin2hex($cipherText . $tag);
    }

    private function decrypt(string $encryptedText, string $key): string
    {
        if ($encryptedText === '' || (strlen($encryptedText) % 2) !== 0) {
            throw new RuntimeException('Invalid encrypted Bank Muscat response.');
        }

        $binary = hex2bin($encryptedText);
        if ($binary === false || strlen($binary) < 32) {
            throw new RuntimeException('Invalid encrypted Bank Muscat response.');
        }

        $iv = substr($binary, 0, 16);
        $tag = substr($binary, -16);
        $cipherText = substr($binary, 16, -16);

        $plainText = openssl_decrypt(
            $cipherText,
            'AES-256-GCM',
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        if ($plainText === false) {
            throw new RuntimeException('Unable to decrypt Bank Muscat response.');
        }

        return $plainText;
    }
}
