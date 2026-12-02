<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReservation;
use App\Models\ProductReservationEvent;
use App\Models\ProductReservationPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductReservation::query()->with(['items', 'payments', 'events.user']);

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', (string) $request->input('payment_status'));
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($builder) use ($term) {
                $builder->where('reservation_number', 'like', "%{$term}%")
                    ->orWhere('customer_name', 'like', "%{$term}%")
                    ->orWhere('customer_phone', 'like', "%{$term}%");
            });
        }

        $reservations = $query->latest()->paginate(20)->withQueryString();

        $counts = [
            'all' => ProductReservation::count(),
            'pending_approval' => ProductReservation::where('status', 'pending_approval')->count(),
            'approved' => ProductReservation::where('status', 'approved')->count(),
            'cancelled' => ProductReservation::where('status', 'cancelled')->count(),
        ];

        return view('admin.product-reservations.index', compact('reservations', 'counts'));
    }

    public function updateStatus(Request $request, ProductReservation $reservation)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending_approval,approved,cancelled'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($reservation, $validated) {
            $locked = ProductReservation::query()->lockForUpdate()->findOrFail($reservation->id);
            $oldStatus = $locked->status;
            $newStatus = $validated['status'];

            if ($oldStatus === $newStatus) {
                return;
            }

            if ($newStatus === 'cancelled') {
                $hasPayments = ProductReservationPayment::where('product_reservation_id', $locked->id)->exists()
                    || (float) $locked->deposit_paid > 0;
                if ($hasPayments) {
                    throw ValidationException::withMessages([
                        'status' => 'لا يمكن إلغاء الحجز بعد تسجيل دفعة. سجّل/عالج الاسترداد أولاً.',
                    ]);
                }
            }

            $locked->status = $newStatus;
            if ($newStatus === 'approved') {
                $locked->approved_by = auth()->id();
                $locked->approved_at = now();
                $locked->confirmed_at = now();
                $locked->cancelled_at = null;
            } elseif ($newStatus === 'cancelled') {
                $locked->cancelled_at = now();
            } else {
                $locked->approved_by = null;
                $locked->approved_at = null;
                $locked->confirmed_at = null;
                $locked->cancelled_at = null;
            }
            $locked->save();

            ProductReservationEvent::create([
                'product_reservation_id' => $locked->id,
                'user_id' => auth()->id(),
                'event_type' => 'status_changed',
                'old_value' => $oldStatus,
                'new_value' => $newStatus,
                'description' => $validated['note'] ?? 'تم تحديث حالة الحجز.',
            ]);
        });

        return redirect()->route('admin.product-reservations.index', $request->query())
            ->with('success', 'تم تحديث حالة الحجز بنجاح.');
    }

    public function updateDeposit(Request $request, ProductReservation $reservation)
    {
        $validated = $request->validate([
            'deposit_amount' => ['required', 'numeric', 'min:0', 'max:' . (float) $reservation->subtotal],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($reservation, $validated) {
            $locked = ProductReservation::query()->lockForUpdate()->findOrFail($reservation->id);
            $oldAmount = (float) $locked->deposit_amount;
            $newAmount = round((float) $validated['deposit_amount'], 3);

            $depositPaid = (float) ProductReservationPayment::where('product_reservation_id', $locked->id)
                ->where('payment_type', 'deposit')->sum('amount');
            if ($newAmount < $depositPaid) {
                throw ValidationException::withMessages([
                    'deposit_amount' => 'قيمة العربون المطلوبة لا يمكن أن تقل عن العربون المسجل تحصيله.',
                ]);
            }

            $locked->deposit_amount = $newAmount;
            $locked->save();

            ProductReservationEvent::create([
                'product_reservation_id' => $locked->id,
                'user_id' => auth()->id(),
                'event_type' => 'deposit_requirement_updated',
                'old_value' => number_format($oldAmount, 3, '.', ''),
                'new_value' => number_format($newAmount, 3, '.', ''),
                'description' => $validated['note'] ?? 'تم تحديث قيمة العربون المطلوب.',
            ]);
        });

        return redirect()->route('admin.product-reservations.index', $request->query())
            ->with('success', 'تم تحديث العربون المطلوب.');
    }

    public function recordPayment(Request $request, ProductReservation $reservation)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_type' => ['required', 'in:deposit,balance'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($reservation, $validated) {
            $locked = ProductReservation::query()->lockForUpdate()->findOrFail($reservation->id);

            if ($locked->status !== 'approved') {
                throw ValidationException::withMessages([
                    'amount' => 'يجب الموافقة على الحجز قبل تسجيل أي دفعة.',
                ]);
            }

            $amount = round((float) $validated['amount'], 3);
            $paidSoFar = (float) ProductReservationPayment::where('product_reservation_id', $locked->id)->sum('amount');
            $remaining = round(max(0, (float) $locked->subtotal - $paidSoFar), 3);

            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'قيمة الدفعة أكبر من المبلغ المتبقي (' . number_format($remaining, 3) . ' ر.ع).',
                ]);
            }

            if ($validated['payment_type'] === 'deposit') {
                $depositPaidSoFar = (float) ProductReservationPayment::where('product_reservation_id', $locked->id)
                    ->where('payment_type', 'deposit')->sum('amount');
                $depositLeft = round(max(0, (float) $locked->deposit_amount - $depositPaidSoFar), 3);
                if ($amount > $depositLeft) {
                    throw ValidationException::withMessages([
                        'amount' => 'الدفعة تتجاوز العربون المطلوب المتبقي (' . number_format($depositLeft, 3) . ' ر.ع). اختر دفعة رصيد إذا كان العميل يسدد باقي المبلغ.',
                    ]);
                }
            }

            ProductReservationPayment::create([
                'product_reservation_id' => $locked->id,
                'received_by' => auth()->id(),
                'payment_type' => $validated['payment_type'],
                'amount' => $amount,
                'payment_method' => $validated['payment_method'] ?? null,
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $newPaid = round($paidSoFar + $amount, 3);
            $newDepositPaid = $validated['payment_type'] === 'deposit'
                ? round((float) $locked->deposit_paid + $amount, 3)
                : (float) $locked->deposit_paid;

            $locked->deposit_paid = $newDepositPaid;
            $locked->remaining_amount = round(max(0, (float) $locked->subtotal - $newPaid), 3);
            $locked->payment_status = $locked->remaining_amount <= 0 ? 'paid' : 'partial';
            $locked->save();

            ProductReservationEvent::create([
                'product_reservation_id' => $locked->id,
                'user_id' => auth()->id(),
                'event_type' => 'payment_received',
                'old_value' => number_format($remaining, 3, '.', ''),
                'new_value' => number_format($locked->remaining_amount, 3, '.', ''),
                'description' => 'تم تسجيل دفعة ' . ($validated['payment_type'] === 'deposit' ? 'عربون' : 'سداد رصيد') . ' بقيمة ' . number_format($amount, 3) . ' ر.ع.',
            ]);
        });

        return redirect()->route('admin.product-reservations.index', $request->query())
            ->with('success', 'تم تسجيل الدفعة وتحديث المبلغ المتبقي.');
    }
}
