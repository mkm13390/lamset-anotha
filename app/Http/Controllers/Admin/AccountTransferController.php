<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialAccount;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountTransferController extends Controller
{
    public function __construct(
        private readonly FinanceService $financeService
    ) {
    }

    public function index(): View
    {
        $accounts = FinancialAccount::query()
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view(
            'admin.finance.transfers.index',
            compact('accounts')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_account_id' => [
                'required',
                'integer',
                'exists:financial_accounts,id',
                'different:to_account_id',
            ],
            'to_account_id' => [
                'required',
                'integer',
                'exists:financial_accounts,id',
                'different:from_account_id',
            ],
            'amount' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'transaction_date' => [
                'required',
                'date',
            ],
            'reference' => [
                'nullable',
                'string',
                'max:150',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $accounts = FinancialAccount::query()
                ->whereIn('id', [
                    $validated['from_account_id'],
                    $validated['to_account_id'],
                ])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $from = $accounts->get(
                (int) $validated['from_account_id']
            );

            $to = $accounts->get(
                (int) $validated['to_account_id']
            );

            if (! $from || ! $to) {
                throw ValidationException::withMessages([
                    'from_account_id' => 'تعذر العثور على أحد الحسابات.',
                ]);
            }

            if (! $from->is_active || ! $to->is_active) {
                throw ValidationException::withMessages([
                    'from_account_id' =>
                        'يجب أن يكون الحساب المصدر والمستلم مفعّلين.',
                ]);
            }

            if ($from->currency !== $to->currency) {
                throw ValidationException::withMessages([
                    'to_account_id' =>
                        'لا يمكن التحويل مباشرة بين حسابين بعملتين مختلفتين.',
                ]);
            }

            $amount = round((float) $validated['amount'], 3);

            $transferReference =
                $validated['reference']
                ?: 'TRF-' . now()->format('YmdHis');

            $descriptionOut =
                'تحويل إلى: ' . $to->name;

            $descriptionIn =
                'تحويل من: ' . $from->name;

            $out = $this->financeService->createTransaction([
                'financial_account_id' => $from->id,
                'transaction_type' => 'transfer_out',
                'amount' => $amount,
                'transaction_date' => $validated['transaction_date'],
                'category' => 'account_transfer',
                'reference' => $transferReference,
                'description' => $descriptionOut,
                'source_type' => 'account_transfer',
                'source_id' => $to->id,
                'notes' => $validated['notes'] ?? null,
            ]);

            $this->financeService->createTransaction([
                'financial_account_id' => $to->id,
                'transaction_type' => 'transfer_in',
                'amount' => $amount,
                'transaction_date' => $validated['transaction_date'],
                'category' => 'account_transfer',
                'reference' => $transferReference,
                'description' => $descriptionIn,
                'source_type' => 'account_transfer',
                'source_id' => $out->id,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return back()->with(
            'success',
            'تم التحويل بين الحسابات وتحديث الرصيدين بنجاح.'
        );
    }
}
