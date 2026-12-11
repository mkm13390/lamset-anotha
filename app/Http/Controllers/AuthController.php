<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LoginAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function show(Request $request)
    {
        if (Auth::check()) {
            return redirect()->to($this->destinationFor(Auth::user()));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $login = trim($validated['login']);

        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'phone';

        $credentials = [
            $field => $login,
            'password' => $validated['password'],
        ];

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            $this->audit($request, null, 'login_failed', $login);
            return back()
                ->withInput($request->except('password'))
                ->withErrors([
                    'login' => 'بيانات تسجيل الدخول غير صحيحة.',
                ]);
        }

        $user = $request->user();

        if (isset($user->is_active) && !$user->is_active) {
            $this->audit($request, $user, 'login_failed', $login, ['reason' => 'inactive']);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'login' => 'هذا الحساب موقوف حاليًا.',
            ]);
        }

        $request->session()->regenerate();
        $this->audit($request, $user, 'login_success', $login);

        return redirect()->intended($this->destinationFor($user));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'accept_terms' => ['accepted'],
            'accept_guardian_or_adult' => ['accepted'],
        ], [
            'accept_terms.accepted' => 'يجب الموافقة على الشروط وسياسة الخصوصية لإنشاء الحساب.',
            'accept_guardian_or_adult.accepted' => 'يجب تأكيد العمر أو موافقة ولي الأمر لإنشاء الحساب.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
        ]);

        // These columns already exist in the project; set explicitly for clarity.
        $user->role = 'customer';
        $user->is_active = true;
        $user->save();

        try {
            if (!empty($user->email)) {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeCustomer($user));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->to($this->destinationFor($user))
            ->with('success', 'تم إنشاء حسابك بنجاح.');
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        $this->audit($request, $user, 'logout', $user?->email);
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'تم تسجيل الخروج بنجاح.');
    }

    private function destinationFor(?User $user): string
    {
        if ($user && in_array($user->role, ['admin', 'staff'], true)) {
            return route('admin.dashboard');
        }

        return route('account.index');
    }

    private function audit(Request $request, ?User $user, string $event, ?string $identifier, array $metadata = []): void
    {
        try {
            if (! Schema::hasTable('login_audits')) return;

            LoginAudit::create([
                'user_id' => $user?->id,
                'email_or_identifier' => $identifier,
                'event_type' => $event,
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
                'is_suspicious' => false,
                'metadata' => $metadata,
                'occurred_at' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
