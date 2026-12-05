<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentTerminal;
use App\Models\PosTerminalTransaction;
use App\Services\PaymentTerminalService;
use App\Services\ThawaniPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * POS Payment Gateway Controller
 *
 * يوفر نقاط نهاية AJAX لنقطة البيع لمعالجة:
 * - الدفع عبر Thawani Pay (QR + رابط)
 * - الدفع اليدوي عبر ماكينة بنك مسقط اللاسلكية
 */
class PosGatewayController extends Controller
{
    public function __construct(
        private readonly ThawaniPaymentService  $thawani,
        private readonly PaymentTerminalService $terminalService,
    ) {}

    /* ═══════════════════════════════════════════════
       Thawani Pay — إنشاء جلسة دفع للـ POS
    ═══════════════════════════════════════════════ */

    /**
     * POST /admin/pos/payment/thawani/session
     *
     * ينشئ جلسة ثواني للمبلغ المحدد قبل إتمام البيع.
     * يُرجع رابط الدفع لرسم QR Code.
     */
    public function thawaniCreateSession(Request $request): JsonResponse
    {
        $request->validate([
            'amount'    => ['required', 'numeric', 'min:0.001'],
            'reference' => ['required', 'string', 'max:120'],
        ]);

        $amount    = round((float) $request->amount, 3);
        $reference = $request->reference;

        if (!$this->thawani->configured()) {
            return response()->json([
                'ok'      => false,
                'message' => 'Thawani غير مُهيأ. أضف THAWANI_SECRET_KEY و THAWANI_PUBLISHABLE_KEY في ملف .env',
            ], 422);
        }

        $amountBaisa = $this->thawani->amountInBaisa($amount);

        if ($amountBaisa < 100) {
            return response()->json([
                'ok'      => false,
                'message' => 'الحد الأدنى للدفع 0.100 ر.ع',
            ], 422);
        }

        try {
            // Build the session using Thawani's internal HTTP client
            $apiUrl      = rtrim((string) config('services.thawani.api_url'), '/');
            $secretKey   = (string) config('services.thawani.secret_key');
            $checkoutUrl = rtrim((string) config('services.thawani.checkout_url'), '/');
            $pubKey      = (string) config('services.thawani.publishable_key');

            $payload = [
                'client_reference_id'  => $reference,
                'mode'                 => 'payment',
                'products'             => [[
                    'name'        => 'مشتريات من ' . config('app.name'),
                    'quantity'    => 1,
                    'unit_amount' => $amountBaisa,
                ]],
                'success_url'          => route('admin.pos.payment.thawani.callback', ['ref' => $reference]),
                'cancel_url'           => route('admin.pos.payment.thawani.callback', ['ref' => $reference, 'cancelled' => 1]),
                'expire_in_minutes'    => 10,
                'save_card_on_success' => false,
                'metadata'             => [
                    'pos_reference' => $reference,
                    'user_id'       => auth()->id(),
                ],
            ];

            $response = Http::baseUrl($apiUrl)
                ->acceptJson()->asJson()
                ->connectTimeout(8)->timeout(20)
                ->withHeaders(['thawani-api-key' => $secretKey])
                ->post('/checkout/session', $payload);

            if (!$response->successful()) {
                throw new \RuntimeException(
                    'رمز الاستجابة: ' . $response->status()
                );
            }

            $body      = $response->json();
            $sessionId = data_get($body, 'data.session_id');

            if (!$sessionId) {
                throw new \RuntimeException('لم تُرجع ثواني رقم الجلسة');
            }

            $payUrl = $checkoutUrl . '/pay/' . rawurlencode($sessionId)
                . '?key=' . rawurlencode($pubKey);

            // Log transaction record as pending
            do {
                $txnNumber = 'THW-POS-' . now()->format('YmdHis') . '-' . random_int(1000, 9999);
            } while (PosTerminalTransaction::where('transaction_number', $txnNumber)->exists());

            // Find or create Thawani terminal record
            $terminal = PaymentTerminal::firstOrCreate(
                ['provider' => 'thawani', 'integration_type' => 'api'],
                [
                    'name'       => 'Thawani Pay',
                    'bank_name'  => 'Thawani Pay',
                    'is_active'  => true,
                    'is_default' => false,
                ]
            );

            PosTerminalTransaction::create([
                'transaction_number'  => $txnNumber,
                'payment_terminal_id' => $terminal->id,
                'user_id'             => auth()->id(),
                'transaction_type'    => 'sale',
                'amount'              => $amount,
                'status'              => 'pending',
                'bank_reference'      => $sessionId,
                'request_payload'     => $payload,
                'sent_at'             => now(),
            ]);

            return response()->json([
                'ok'         => true,
                'session_id' => $sessionId,
                'pay_url'    => $payUrl,
                'txn_number' => $txnNumber,
            ]);
        } catch (\Throwable $e) {
            Log::error('POS Thawani session error', [
                'msg'       => $e->getMessage(),
                'reference' => $reference,
            ]);
            return response()->json([
                'ok'      => false,
                'message' => 'فشل إنشاء جلسة الدفع: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * GET /admin/pos/payment/thawani/check/{sessionId}
     *
     * يستعلم ثواني عن حالة الدفع. يُستدعى كل بضع ثوان من الـ POS.
     */
    public function thawaniCheckStatus(Request $request, string $sessionId): JsonResponse
    {
        try {
            $body   = $this->thawani->retrieveSession($sessionId);
            $status = data_get($body, 'data.payment_status', 'unknown');
            $paid   = $status === 'paid';

            // Update our record if paid
            if ($paid) {
                PosTerminalTransaction::where('bank_reference', $sessionId)
                    ->where('status', 'pending')
                    ->update(['status' => 'approved', 'completed_at' => now()]);
            }

            return response()->json([
                'ok'     => true,
                'paid'   => $paid,
                'status' => $status,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok'      => false,
                'paid'    => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * GET /admin/pos/payment/thawani/callback
     *
     * صفحة رد ثواني (success_url / cancel_url).
     * في POS تُغلق النافذة وتُبلّغ الـ polling.
     */
    public function thawaniCallback(Request $request)
    {
        // Simply render a page that closes itself
        // The POS polling loop will detect the approval
        return response()->view('admin.pos.payment-callback', [
            'cancelled' => (bool) $request->query('cancelled'),
        ])->header('X-Frame-Options', 'SAMEORIGIN');
    }

    /* ═══════════════════════════════════════════════
       جهاز POS اللاسلكي — الإدخال اليدوي
       (ماكينة بنك مسقط Ingenico/Verifone Wireless)
    ═══════════════════════════════════════════════ */

    /**
     * POST /admin/pos/payment/terminal/manual-approve
     *
     * يُسجّل موافقة يدوية بعد أن يُدخل الكاشير رمز الموافقة
     * الذي ظهر على شاشة ماكينة بنك مسقط اللاسلكية.
     */
    public function terminalManualApprove(Request $request): JsonResponse
    {
        $request->validate([
            'approval_code' => ['required', 'string', 'max:60'],
            'amount'        => ['required', 'numeric', 'min:0.001'],
            'masked_card'   => ['nullable', 'string', 'max:50'],
            'card_scheme'   => ['nullable', 'string', 'max:30'],
        ]);

        try {
            // Find the default active terminal
            $terminal = PaymentTerminal::where('is_active', true)
                ->where('is_default', true)
                ->first()
                ?? PaymentTerminal::where('is_active', true)->first();

            if (!$terminal) {
                // Create a default "Bank Muscat" terminal record on first use
                $terminal = PaymentTerminal::firstOrCreate(
                    ['bank_name' => 'بنك مسقط', 'integration_type' => 'manual'],
                    [
                        'name'       => 'ماكينة بنك مسقط اللاسلكية',
                        'provider'   => 'bankmuscat',
                        'is_active'  => true,
                        'is_default' => true,
                    ]
                );
            }

            do {
                $txnNumber = 'BM-' . now()->format('YmdHis') . '-' . random_int(1000, 9999);
            } while (PosTerminalTransaction::where('transaction_number', $txnNumber)->exists());

            PosTerminalTransaction::create([
                'transaction_number'  => $txnNumber,
                'payment_terminal_id' => $terminal->id,
                'user_id'             => auth()->id(),
                'transaction_type'    => 'sale',
                'amount'              => round((float) $request->amount, 3),
                'status'              => 'approved',
                'approval_code'       => strtoupper(trim($request->approval_code)),
                'masked_card'         => $request->masked_card,
                'card_scheme'         => $request->card_scheme,
                'response_payload'    => ['source' => 'manual_pos_entry'],
                'sent_at'             => now(),
                'completed_at'        => now(),
            ]);

            return response()->json([
                'ok'           => true,
                'txn_number'   => $txnNumber,
                'approval_code' => strtoupper(trim($request->approval_code)),
            ]);
        } catch (\Throwable $e) {
            Log::error('POS manual terminal approve error', ['msg' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
