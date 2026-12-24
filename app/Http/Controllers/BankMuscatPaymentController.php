<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\BankMuscatPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class BankMuscatPaymentController extends Controller
{
    public function __construct(
        private readonly BankMuscatPaymentService $bankMuscat
    ) {
    }

    public function response(Request $request)
    {
        $encryptedResponse = (string) $request->input('encResp', '');

        if ($encryptedResponse === '') {
            Log::warning('Bank Muscat returned an empty encrypted response.');
            return redirect()
                ->route('checkout.index')
                ->withErrors(['checkout' => 'لم تصل نتيجة الدفع من بنك مسقط. يمكنك المحاولة مجددًا.']);
        }

        try {
            $decrypted = $this->bankMuscat->decryptResponse($encryptedResponse);
            $data = [];
            parse_str($decrypted, $data);
        } catch (Throwable $exception) {
            report($exception);
            return response('Invalid payment response.', 422);
        }

        $transactionNumber = (string) ($data['order_id'] ?? '');
        if ($transactionNumber === '') {
            Log::warning('Bank Muscat response did not contain order_id.');
            return response('Invalid payment response.', 422);
        }

        $payment = PaymentTransaction::query()
            ->with(['payable', 'gateway'])
            ->where('transaction_number', $transactionNumber)
            ->whereHas('gateway', fn ($query) => $query->where('code', 'bank_muscat'))
            ->first();

        if (! $payment || ! ($payment->payable instanceof Order)) {
            Log::warning('Bank Muscat response matched no payment transaction.', [
                'transaction_number' => $transactionNumber,
            ]);
            return response('Unknown payment transaction.', 404);
        }

        $order = $payment->payable;
        $returnedCurrency = strtoupper((string) ($data['currency'] ?? ''));
        $returnedAmount = $data['amount'] ?? null;
        $expectedCurrency = strtoupper((string) ($payment->currency ?: 'OMR'));

        $amountMatches = is_numeric($returnedAmount)
            && hash_equals(
                $this->bankMuscat->formatAmount((float) $payment->amount),
                $this->bankMuscat->formatAmount((float) $returnedAmount)
            );

        if (
            ! $amountMatches
            || $returnedCurrency !== $expectedCurrency
            || $returnedCurrency !== 'OMR'
        ) {
            Log::critical('Bank Muscat response amount/currency mismatch.', [
                'transaction_number' => $transactionNumber,
                'expected_amount' => $this->bankMuscat->formatAmount((float) $payment->amount),
                'returned_amount' => is_scalar($returnedAmount) ? (string) $returnedAmount : null,
                'expected_currency' => $expectedCurrency,
                'returned_currency' => $returnedCurrency,
            ]);

            return response('Payment verification failed.', 422);
        }

        $status = (string) ($data['order_status'] ?? '');
        if ($status === 'Success') {
            DB::transaction(function () use ($payment, $order, $data) {
                $lockedPayment = PaymentTransaction::query()
                    ->lockForUpdate()
                    ->findOrFail($payment->id);
                $lockedOrder = Order::query()
                    ->lockForUpdate()
                    ->findOrFail($order->id);

                // Never allow a repeated callback to downgrade or duplicate a paid order.
                if ($lockedPayment->status !== 'paid') {
                    $lockedPayment->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                        'external_transaction_id' => (string) ($data['tracking_id'] ?? $lockedPayment->external_transaction_id),
                        'bank_reference' => (string) ($data['bank_ref_no'] ?? $lockedPayment->bank_reference),
                        'rrn' => (string) ($data['bank_ref_no'] ?? $lockedPayment->rrn),
                        'approval_code' => (string) ($data['approval_code'] ?? $lockedPayment->approval_code),
                        'card_scheme' => (string) ($data['card_name'] ?? $data['payment_mode'] ?? $lockedPayment->card_scheme),
                        'masked_card' => (string) ($data['masked_card'] ?? $lockedPayment->masked_card),
                        'response_payload' => $data,
                        'failure_code' => null,
                        'failure_message' => null,
                    ]);

                    $lockedOrder->update([
                        'payment_status' => 'paid',
                        'paid_at' => now(),
                    ]);
                }
            });

            if (\Illuminate\Support\Facades\Cache::add('order-placed-mail-' . $order->id, 1, now()->addDay())) {
                $order->loadMissing('items');

                try {
                    $adminTo = config('reservation_notify.to') ?: config('mail.from.address');
                    if ($adminTo) {
                        \Illuminate\Support\Facades\Mail::to($adminTo)->send(new \App\Mail\OrderPlacedAdmin($order));
                    }
                } catch (Throwable $mailError) {
                    report($mailError);
                }

                try {
                    if ($order->email) {
                        \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderPlacedCustomer($order));
                    }
                } catch (Throwable $mailError) {
                    report($mailError);
                }
            }

            $request->session()->put('last_order_id', $order->id);
            $request->session()->put('order_id', $order->id);
            $request->session()->forget(['cart', 'coupon_code', 'checkout_token']);

            return redirect()->route('orders.success');
        }

        $failedStatus = $status === 'Aborted' ? 'cancelled' : 'failed';
        DB::transaction(function () use ($payment, $order, $data, $failedStatus, $status) {
            $lockedPayment = PaymentTransaction::query()
                ->lockForUpdate()
                ->findOrFail($payment->id);
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($lockedPayment->status !== 'paid') {
                $lockedPayment->update([
                    'status' => $failedStatus,
                    'failed_at' => now(),
                    'response_payload' => $data,
                    'failure_code' => 'bank_muscat_' . strtolower($status ?: 'unknown'),
                    'failure_message' => (string) ($data['failure_message'] ?? 'لم تكتمل عملية الدفع.'),
                ]);
                $lockedOrder->update(['payment_status' => 'failed']);
            }
        });

        return redirect()
            ->route('checkout.index')
            ->withErrors([
                'checkout' => $status === 'Aborted'
                    ? 'ألغيت عملية الدفع. يمكنك المحاولة مجددًا.'
                    : 'لم تنجح عملية الدفع عبر بنك مسقط. يمكنك المحاولة مجددًا.',
            ]);
    }
}
