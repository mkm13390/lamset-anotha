<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\StorefrontCartService;
use App\Services\ThawaniPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ThawaniPaymentController extends Controller
{
    public function __construct(
        private readonly ThawaniPaymentService $thawani,
        private readonly StorefrontCartService $cartService
    ) {
    }

    public function success(
        Request $request,
        string $transaction
    ): RedirectResponse {
        $payment = $this->findTransaction($transaction);
        $order = $payment->payable;

        if (! ($order instanceof Order)) {
            abort(404);
        }

        if ($payment->status !== 'paid') {
            try {
                $response = $this->thawani->retrieveSession(
                    (string) $payment->external_transaction_id
                );
            } catch (Throwable $exception) {
                report($exception);

                return redirect()
                    ->route('checkout.index')
                    ->withErrors([
                        'checkout' =>
                            'تعذر التحقق من الدفع الآن. لم يُفقد طلبك؛ حاول بعد قليل.',
                    ]);
            }

            if (! $this->sessionMatchesOrder($response, $order)) {
                abort(422, 'بيانات عملية الدفع لا تطابق الطلب.');
            }

            if (data_get($response, 'data.payment_status') !== 'paid') {
                return redirect()
                    ->route('checkout.index')
                    ->withErrors([
                        'checkout' =>
                            'لم تؤكد ثواني نجاح الدفع حتى الآن.',
                    ]);
            }

            $this->markPaid($payment, $order, $response);
        }

        $this->cartService->markRecovered($request);

        $request->session()->forget([
            'cart',
            'coupon_code',
            'checkout_token',
        ]);
        $request->session()->put('last_order_id', $order->id);

        return redirect()
            ->route('orders.success')
            ->with('order_number', $order->order_number)
            ->with('order_id', $order->id);
    }

    public function cancel(
        string $transaction
    ): RedirectResponse {
        $payment = $this->findTransaction($transaction);

        if (! in_array($payment->status, ['paid', 'refunded'], true)) {
            $payment->update([
                'status' => 'cancelled',
                'failed_at' => now(),
                'failure_code' => 'customer_cancelled',
                'failure_message' => 'ألغى العميل صفحة الدفع.',
            ]);

            if ($payment->payable instanceof Order) {
                $payment->payable->update([
                    'payment_status' => 'failed',
                ]);
            }
        }

        return redirect()
            ->route('checkout.index')
            ->withErrors([
                'checkout' =>
                    'تم إلغاء الدفع. يمكنك المحاولة مجددًا ولم يتكرر الطلب.',
            ]);
    }

    public function webhook(Request $request): JsonResponse
    {
        $body = $request->getContent();

        if (! $this->thawani->verifyWebhook(
            $body,
            $request->header('thawani-timestamp'),
            $request->header('thawani-signature')
        )) {
            return response()->json([
                'message' => 'Invalid signature.',
            ], 401);
        }

        $payload = json_decode($body, true);

        if (! is_array($payload)) {
            return response()->json([
                'message' => 'Invalid JSON.',
            ], 422);
        }

        $event = (string) ($payload['event_type'] ?? '');
        $sessionId = data_get($payload, 'data.session_id');
        $invoice = data_get($payload, 'data.checkout_invoice')
            ?? data_get($payload, 'data.invoice');

        if (! filled($sessionId) && ! filled($invoice)) {
            return response()->json(['received' => true]);
        }

        $payment = PaymentTransaction::query()
            ->with('payable')
            ->whereHas('gateway', fn ($query) =>
                $query->where('code', 'thawani')
            )
            ->when(
                filled($sessionId),
                fn ($query) => $query->where(
                    'external_transaction_id',
                    $sessionId
                ),
                fn ($query) => $query->where(
                    'bank_reference',
                    $invoice
                )
            )
            ->first();

        if (! $payment || ! ($payment->payable instanceof Order)) {
            return response()->json(['received' => true]);
        }

        $order = $payment->payable;
        $isPaid = $event === 'checkout.completed'
            && data_get($payload, 'data.payment_status') === 'paid';

        $isPaid = $isPaid || $event === 'payment.succeeded';

        if ($isPaid) {
            if (! $this->webhookAmountMatches($payload, $order)) {
                return response()->json([
                    'message' => 'Amount mismatch.',
                ], 422);
            }

            $this->markPaid($payment, $order, $payload);
        } elseif ($event === 'payment.failed') {
            $payment->update([
                'status' => 'failed',
                'failed_at' => now(),
                'response_payload' => $payload,
                'failure_code' => 'thawani_failed',
                'failure_message' => (string) (
                    data_get($payload, 'data.reason')
                    ?: 'فشلت عملية الدفع.'
                ),
            ]);

            $order->update(['payment_status' => 'failed']);
        }

        return response()->json(['received' => true]);
    }

    private function findTransaction(
        string $transaction
    ): PaymentTransaction {
        return PaymentTransaction::query()
            ->with(['payable', 'gateway'])
            ->where('transaction_number', $transaction)
            ->whereHas('gateway', fn ($query) =>
                $query->where('code', 'thawani')
            )
            ->firstOrFail();
    }

    private function sessionMatchesOrder(
        array $response,
        Order $order
    ): bool {
        return hash_equals(
            (string) $order->order_number,
            (string) data_get(
                $response,
                'data.client_reference_id',
                ''
            )
        ) && (int) data_get($response, 'data.total_amount', -1)
            === $this->thawani->amountInBaisa((float) $order->total);
    }

    private function webhookAmountMatches(
        array $payload,
        Order $order
    ): bool {
        $amount = data_get($payload, 'data.total_amount');

        if ($amount === null) {
            $amount = data_get($payload, 'data.amount');
        }

        return is_numeric($amount)
            && (int) $amount
                === $this->thawani->amountInBaisa((float) $order->total);
    }

    private function markPaid(
        PaymentTransaction $payment,
        Order $order,
        array $payload
    ): void {
        DB::transaction(function () use ($payment, $order, $payload) {
            $lockedPayment = PaymentTransaction::query()
                ->lockForUpdate()
                ->findOrFail($payment->id);

            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($lockedPayment->status === 'paid') {
                return;
            }

            $lockedPayment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'response_payload' => $payload,
                'masked_card' => data_get($payload, 'data.masked_card'),
                'card_scheme' => data_get($payload, 'data.card_type'),
                'failure_code' => null,
                'failure_message' => null,
            ]);

            $lockedOrder->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);
        });
    }
}
