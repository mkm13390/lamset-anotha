<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\PosOperationsController;
use App\Http\Controllers\Admin\PosShiftController;
use App\Http\Controllers\Controller;
use App\Models\CashRegister;
use App\Models\PosSale;
use App\Models\PosShift;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

/**
 * Staff app: stock adjustments and POS sales.
 * Every write is delegated to the SAME admin controller the web panel uses, so validation, stock locking,
 * cash-drawer and receipt rules stay in one place. Each write needs an idempotency_key so a retry after a
 * dropped connection can never add stock or record a sale twice.
 */
class StaffOpsController extends Controller
{
    /** Returns the cached result for a repeated key, or null when the key is new (and reserves it). */
    private function once(Request $request, string $scope): ?JsonResponse
    {
        $request->validate(['idempotency_key' => ['required', 'string', 'min:8', 'max:80']]);
        $key = 'staffop:' . $scope . ':' . $request->user()->id . ':' . $request->input('idempotency_key');

        if (!Cache::add($key, 'pending', now()->addDay())) {
            $prev = Cache::get($key);

            return response()->json(is_array($prev)
                ? $prev + ['duplicate' => true]
                : ['ok' => false, 'message' => 'request_in_progress'], is_array($prev) ? 200 : 409);
        }

        $request->attributes->set('idem_key', $key);

        return null;
    }

    private function done(Request $request, array $payload): JsonResponse
    {
        Cache::put($request->attributes->get('idem_key'), $payload, now()->addDay());

        return response()->json($payload);
    }

    private function release(Request $request): void
    {
        if ($k = $request->attributes->get('idem_key')) {
            Cache::forget($k);
        }
    }

    // ───────────── stock adjustment ─────────────

    public function adjustStock(Request $request): JsonResponse
    {
        $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'type' => ['required', 'in:stock_in,adjustment_in,adjustment_out'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'reason' => ['required', 'string', 'min:3', 'max:300'],
        ]);

        if ($dup = $this->once($request, 'stock')) {
            return $dup;
        }

        try {
            $request->merge([
                'product_variant_id' => (int) $request->input('variant_id'),
                'notes' => $request->input('reason'),
                'reference' => 'staff-app',
            ]);
            app(InventoryController::class)->storeMovement($request);
        } catch (\Throwable $e) {
            $this->release($request);
            throw $e;
        }

        $v = ProductVariant::find((int) $request->input('variant_id'));

        return $this->done($request, ['ok' => true, 'variant_id' => $v->id, 'stock' => (int) $v->stock_quantity]);
    }

    // ───────────── POS ─────────────

    private function shiftJson(?PosShift $s): ?array
    {
        return $s ? [
            'id' => $s->id,
            'cash_register_id' => $s->cash_register_id,
            'register' => $s->cashRegister->name ?? null,
            'opened_at' => optional($s->opened_at)->toIso8601String(),
            'opening_cash' => number_format((float) $s->opening_cash, 3, '.', ''),
            'cash_sales' => number_format((float) $s->cash_sales, 3, '.', ''),
        ] : null;
    }

    private function openShift(Request $request): ?PosShift
    {
        return PosShift::query()->with('cashRegister')->where('user_id', $request->user()->id)->where('status', 'open')->latest('opened_at')->first();
    }

    public function posState(Request $request): JsonResponse
    {
        return response()->json([
            'ok' => true,
            'shift' => $this->shiftJson($this->openShift($request)),
            'registers' => CashRegister::query()->where('is_active', true)->orderBy('name')->get()->map(fn ($r) => ['id' => $r->id, 'name' => $r->name])->values(),
        ]);
    }

    public function openPosShift(Request $request): JsonResponse
    {
        $request->validate([
            'cash_register_id' => ['required', 'integer', 'exists:cash_registers,id'],
            'opening_cash' => ['required', 'numeric', 'min:0', 'max:100000'],
        ]);

        if ($this->openShift($request)) {
            return response()->json(['ok' => false, 'message' => 'shift_already_open'], 422);
        }

        app(PosShiftController::class)->open($request);

        return response()->json(['ok' => true, 'shift' => $this->shiftJson($this->openShift($request))]);
    }

    public function posVariants(Request $request): JsonResponse
    {
        $request->validate(['q' => ['nullable', 'string', 'max:60']]);

        return app(PosOperationsController::class)->searchVariants($request);
    }

    public function posSale(Request $request): JsonResponse
    {
        $request->validate([
            'payment_method' => ['required', 'in:cash,card,transfer'],
            'items' => ['required', 'array', 'min:1', 'max:40'],
            'items.*.product_variant_id' => ['required', 'integer', 'distinct', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'items.*.line_discount' => ['nullable', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (!$this->openShift($request)) {
            return response()->json(['ok' => false, 'message' => 'no_open_shift'], 422);
        }

        if ($dup = $this->once($request, 'pos')) {
            return $dup;
        }

        $uid = $request->user()->id;
        $before = (int) PosSale::where('user_id', $uid)->max('id');

        try {
            // the web controller accepts only these fields here: no exchange links, no held sales, no manual payments array
            $request->replace($request->only(['payment_method', 'items', 'discount_amount', 'customer_name', 'customer_phone', 'notes']));
            app(PosController::class)->store($request);
        } catch (\Throwable $e) {
            $this->release($request);
            throw $e;
        }

        $sale = PosSale::where('user_id', $uid)->where('id', '>', $before)->latest('id')->first();

        if (!$sale) {
            $this->release($request);
            $errs = session()->get('errors');
            $msg = $errs ? ($errs->first() ?: 'sale_rejected') : 'sale_rejected';

            return response()->json(['ok' => false, 'message' => $msg], 422);
        }

        $url = URL::temporarySignedRoute('receipt.shared', now()->addDays(30), ['sale' => $sale->id]);

        return $this->done($request, [
            'ok' => true,
            'sale' => [
                'id' => $sale->id,
                'sale_number' => $sale->sale_number,
                'total' => number_format((float) $sale->total, 3, '.', ''),
                'payment_method' => $sale->payment_method,
                'cash_received' => $sale->cash_received,
                'change_due' => $sale->change_due,
            ],
            'receipt_url' => $url,
        ]);
    }
}
