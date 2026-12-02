<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use App\Services\ThawaniPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentAdminController extends Controller
{
    public function __construct(
        private readonly ThawaniPaymentService $thawani
    ) {
    }

    public function index(Request $request)
    {
        $gateways = PaymentGateway::query()
            ->orderBy('name_ar')
            ->get();

        $transactions = PaymentTransaction::query()
            ->with(['gateway', 'user'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', $request->string('type')->toString());
            })
            ->latest()
            ->paginate(40)
            ->withQueryString();

        $integrationStatus = [
            'thawani' => [
                'code' => 'thawani',
                'name' => 'ثواني',
                'enabled' => $this->thawani->enabled(),
                'open' => $this->thawani->isOpen(),
                'configured' => $this->thawani->configured(),
                'webhook_configured' => filled(
                    config('services.thawani.webhook_secret')
                ),
                'mode' => config('services.thawani.mode', 'test'),
                'webhook_url' => route('payments.thawani.webhook'),
            ],
            'bank_muscat' => [
                'code' => 'bank_muscat',
                'name' => 'بنك مسقط',
                'enabled' => (bool) config('services.bank_muscat.enabled'),
                'open' => (bool) config('services.bank_muscat.enabled'),
                'configured' => filled(config('services.bank_muscat.merchant_id'))
                    && filled(config('services.bank_muscat.gateway_url')),
                'mode' => 'يتطلب حزمة ربط التاجر',
                'webhook_url' => null,
                'webhook_configured' => false,
            ],
        ];

        return view('admin.payments.index', compact(
            'gateways',
            'transactions',
            'integrationStatus'
        ));
    }

    public function toggleThawani(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        $shouldEnable = (bool) $validated['enabled'];

        if ($shouldEnable && ! $this->thawani->configured()) {
            return back()->withErrors([
                'thawani' =>
                    'لا يمكن فتح بوابة ثواني قبل إضافة المفتاح السري والمفتاح العام.',
            ]);
        }

        $gateway = PaymentGateway::query()->firstOrCreate(
            ['code' => 'thawani'],
            [
                'name_ar' => 'ثواني',
                'name_en' => 'Thawani',
                'gateway_type' => 'online_gateway',
                'integration_type' => 'redirect',
                'supports_refund' => false,
                'supports_partial_refund' => false,
                'currency' => 'OMR',
                'is_active' => $shouldEnable,
            ]
        );

        $gateway->update([
            'is_active' => $shouldEnable,
        ]);

        return back()->with(
            'success',
            $shouldEnable
                ? 'تم فتح بوابة ثواني، وأصبح الدفع الإلكتروني متاحًا للعملاء.'
                : 'تم إغلاق بوابة ثواني، ولن يتم إنشاء دفعات إلكترونية جديدة.'
        );
    }

    public function storeGateway(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:160'],
            'name_en' => ['nullable', 'string', 'max:160'],
            'code' => ['required', 'string', 'max:100', 'unique:payment_gateways,code'],
            'gateway_type' => [
                'required',
                'in:cash,cod,card,bank_transfer,online_gateway,store_credit,gift_card,other',
            ],
            'integration_type' => [
                'required',
                'in:manual,redirect,api,hosted_fields,app_to_app',
            ],
            'supports_refund' => ['nullable', 'boolean'],
            'supports_partial_refund' => ['nullable', 'boolean'],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        PaymentGateway::create([
            ...$validated,
            'supports_refund' => (bool) ($validated['supports_refund'] ?? false),
            'supports_partial_refund' => (bool) (
                $validated['supports_partial_refund'] ?? false
            ),
            'currency' => strtoupper($validated['currency'] ?? 'OMR'),
            'is_active' => true,
        ]);

        return back()->with('success', 'تم إنشاء طريقة/بوابة الدفع.');
    }
}
