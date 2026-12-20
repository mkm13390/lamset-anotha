<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\ProductReview;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * Customer accounts + own orders (read-only) for the mobile app.
 * Mirrors the web AuthController / AccountController rules. Checkout itself stays on the website.
 */
class AccountApiController extends Controller
{
    private function userJson(User $u): array
    {
        return [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'role' => $u->role,
        ];
    }

    private function tokenFor(User $u, string $device): string
    {
        $abilities = in_array($u->role, ['admin', 'staff'], true) ? ['staff'] : ['customer'];

        return $u->createToken(Str::limit($device ?: 'mobile', 60, ''), $abilities)->plainTextToken;
    }

    public function register(Request $request): JsonResponse
    {
        $v = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'accept_terms' => ['accepted'],
            'accept_guardian_or_adult' => ['accepted'],
            'device_name' => ['nullable', 'string', 'max:60'],
        ]);

        $user = User::create([
            'name' => $v['name'],
            'phone' => $v['phone'],
            'email' => strtolower($v['email']),
            'password' => $v['password'],
        ]);
        $user->role = 'customer';
        $user->is_active = true;
        $user->save();

        try {
            Mail::to($user->email)->send(new \App\Mail\WelcomeCustomer($user));
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'ok' => true,
            'token' => $this->tokenFor($user, $v['device_name'] ?? 'mobile'),
            'user' => $this->userJson($user),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $v = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:60'],
        ]);

        $login = trim($v['login']);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $user = User::where($field, $field === 'email' ? strtolower($login) : $login)->first();

        if (!$user || !Hash::check($v['password'], (string) $user->password)) {
            return response()->json(['ok' => false, 'message' => 'invalid_credentials'], 422);
        }

        if (isset($user->is_active) && !$user->is_active) {
            return response()->json(['ok' => false, 'message' => 'account_inactive'], 403);
        }

        return response()->json([
            'ok' => true,
            'token' => $this->tokenFor($user, $v['device_name'] ?? 'mobile'),
            'user' => $this->userJson($user),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['ok' => true, 'user' => $this->userJson($request->user())]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['ok' => true]);
    }

    /** Permanent deletion requested by the customer (App Store requirement). Same behaviour as the website. */
    public function destroy(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'confirm_deletion' => ['accepted'],
        ]);

        $user = $request->user();
        abort_unless($user->role === 'customer', 403);

        DB::transaction(function () use ($user) {
            CustomerAddress::where('user_id', $user->id)->delete();
            Wishlist::where('user_id', $user->id)->delete();
            ProductReview::where('user_id', $user->id)->delete();
            $user->tokens()->delete();
            $user->forceFill([
                'name' => 'حساب محذوف',
                'email' => 'deleted-' . $user->id . '@deleted.invalid',
                'phone' => 'deleted-' . $user->id,
                'password' => Hash::make(Str::random(64)),
            ])->save();
        });

        return response()->json(['ok' => true]);
    }

    private function orderJson(Order $o, bool $withItems = false): array
    {
        $row = [
            'id' => $o->id,
            'order_number' => $o->order_number,
            'status' => $o->status,
            'payment_status' => $o->payment_status,
            'payment_method' => $o->payment_method,
            'delivery_method' => $o->delivery_method,
            'currency' => $o->currency,
            'subtotal' => number_format((float) $o->subtotal, 3, '.', ''),
            'discount' => number_format((float) $o->discount_amount, 3, '.', ''),
            'shipping_fee' => number_format((float) $o->shipping_fee, 3, '.', ''),
            'total' => number_format((float) $o->total, 3, '.', ''),
            'created_at' => optional($o->created_at)->toIso8601String(),
        ];

        if ($withItems) {
            $row += [
                'governorate' => $o->governorate,
                'wilayat' => $o->wilayat,
                'address' => $o->address,
                'items' => $o->items->map(fn ($i) => [
                    'name_ar' => $i->product_name_ar,
                    'name_en' => $i->product_name_en,
                    'sku' => $i->sku,
                    'color_ar' => $i->color_name_ar,
                    'color_en' => $i->color_name_en,
                    'size' => $i->size,
                    'quantity' => (int) $i->quantity,
                    'unit_price' => number_format((float) $i->unit_price, 3, '.', ''),
                    'line_total' => number_format((float) $i->line_total, 3, '.', ''),
                    'image' => $i->image ? (str_starts_with($i->image, 'http') ? $i->image : asset('storage/' . ltrim($i->image, '/'))) : null,
                ])->values(),
            ];
        }

        return $row;
    }

    public function orders(Request $request): JsonResponse
    {
        $orders = Order::where('user_id', $request->user()->id)->latest('id')->limit(50)->get();

        return response()->json(['ok' => true, 'orders' => $orders->map(fn ($o) => $this->orderJson($o))->values()]);
    }

    public function order(Request $request, int $id): JsonResponse
    {
        $o = Order::where('user_id', $request->user()->id)->with('items')->find($id);

        if (!$o) {
            return response()->json(['ok' => false, 'message' => 'not_found'], 404);
        }

        return response()->json(['ok' => true, 'order' => $this->orderJson($o, true)]);
    }
}
