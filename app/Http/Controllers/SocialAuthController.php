<?php

namespace App\Http\Controllers;

use App\Models\LoginAudit;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    private const PROVIDERS = ['google', 'facebook', 'snapchat', 'apple'];

    public function redirect(Request $request, string $provider)
    {
        $provider = strtolower($provider);
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);
        $config = config("social.{$provider}", []);

        if (! $this->configured($config)) {
            return redirect()->route('login')->withErrors(['social' => 'طريقة تسجيل الدخول هذه غير مفعلة بعد.']);
        }

        $state = Str::random(64);
        $request->session()->put("social_oauth_state_{$provider}", $state);
        $redirectUri = $this->redirectUri($provider, $config);

        $url = match ($provider) {
            'google' => 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
                'client_id' => $config['client_id'],
                'redirect_uri' => $redirectUri,
                'response_type' => 'code',
                'scope' => 'openid email profile',
                'state' => $state,
                'prompt' => 'select_account',
            ]),
            'facebook' => 'https://www.facebook.com/dialog/oauth?' . http_build_query([
                'client_id' => $config['client_id'],
                'redirect_uri' => $redirectUri,
                'response_type' => 'code',
                'scope' => 'email,public_profile',
                'state' => $state,
            ]),
            'snapchat' => 'https://accounts.snapchat.com/accounts/oauth2/auth?' . http_build_query([
                'client_id' => $config['client_id'],
                'redirect_uri' => $redirectUri,
                'response_type' => 'code',
                'scope' => 'openid profile email',
                'state' => $state,
            ]),
            'apple' => 'https://appleid.apple.com/auth/authorize?' . http_build_query([
                'client_id' => $config['client_id'],
                'redirect_uri' => $redirectUri,
                'response_type' => 'code',
                'scope' => 'name email',
                'state' => $state,
            ]),
        };

        return redirect()->away($url);
    }

    public function callback(Request $request, string $provider)
    {
        $provider = strtolower($provider);
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);

        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors(['social' => 'تم إلغاء تسجيل الدخول أو رفض الصلاحية.']);
        }

        $expected = (string) $request->session()->pull("social_oauth_state_{$provider}", '');
        $received = (string) $request->query('state', '');
        if ($expected === '' || $received === '' || ! hash_equals($expected, $received)) {
            return redirect()->route('login')->withErrors(['social' => 'تعذر التحقق من جلسة تسجيل الدخول. حاولي مرة أخرى.']);
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('login')->withErrors(['social' => 'لم يصل رمز التفويض من مزود تسجيل الدخول.']);
        }

        try {
            $profile = match ($provider) {
                'google' => $this->googleProfile($code),
                'facebook' => $this->facebookProfile($code),
                'snapchat' => $this->snapchatProfile($code),
                'apple' => $this->appleProfile($code),
            };

            if ($provider === 'google' && ($profile['email_verified'] ?? false) !== true) {
                throw new \RuntimeException('Google email is not verified.');
            }

            $providerId = trim((string) ($profile['id'] ?? $profile['sub'] ?? ''));
            $email = strtolower(trim((string) ($profile['email'] ?? '')));
            $name = trim((string) ($profile['name'] ?? ''));
            $avatar = data_get($profile, 'picture.data.url', $profile['picture'] ?? null);

            if ($providerId === '' || $email === '') {
                return redirect()->route('login')->withErrors([
                    'social' => 'لم يرسل مزود التسجيل بريدًا موثقًا. اسمحي بمشاركة البريد ثم حاولي مجددًا.',
                ]);
            }

            $isNewUser = false;
            $user = DB::transaction(function () use ($provider, $providerId, $email, $name, $avatar, &$isNewUser) {
                $social = SocialAccount::query()->where('provider', $provider)
                    ->where('provider_user_id', $providerId)->lockForUpdate()->first();
                if ($social) return $social->user;

                $user = User::query()->where('email', $email)->lockForUpdate()->first();
                if ($user && in_array($user->role, ['admin', 'staff'], true)) {
                    throw new \DomainException('PRIVILEGED_ACCOUNT');
                }

                if (! $user) {
                    $user = new User();
                    $user->name = $name !== '' ? $name : 'عميلة لمسة أنوثة';
                    $user->email = $email;
                    $user->password = Str::random(64);
                    $user->role = 'customer';
                    $user->is_active = true;
                    $user->email_verified_at = now();
                    $user->save();
                    $isNewUser = true;
                }

                SocialAccount::updateOrCreate(
                    ['user_id' => $user->id, 'provider' => $provider],
                    ['provider_user_id' => $providerId, 'email' => $email, 'avatar_url' => is_string($avatar) ? $avatar : null]
                );
                return $user;
            });

            if (! $user || (isset($user->is_active) && ! $user->is_active)) {
                return redirect()->route('login')->withErrors(['social' => 'هذا الحساب موقوف حاليًا.']);
            }

            if ($isNewUser && !empty($user->email)) {
                try {
                    \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeCustomer($user));
                } catch (\Throwable $mailError) {
                    report($mailError);
                }
            }

            Auth::login($user, true);
            $request->session()->regenerate();
            $this->audit($request, $user, 'login_success', $email, ['provider' => $provider]);
            return redirect()->route('account.index');
        } catch (\DomainException $e) {
            if ($e->getMessage() === 'PRIVILEGED_ACCOUNT') {
                return redirect()->route('login')->withErrors([
                    'social' => 'حسابات الإدارة والموظفين تدخل بكلمة المرور فقط لحماية لوحة التحكم.',
                ]);
            }
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            $this->audit($request, null, 'login_failed', null, ['provider' => $provider]);
            return redirect()->route('login')->withErrors([
                'social' => 'تعذر إكمال تسجيل الدخول الخارجي. تحققي من إعدادات المزود ثم حاولي مرة أخرى.',
            ]);
        }
    }

    private function googleProfile(string $code): array
    {
        $config = config('social.google');
        $token = Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/token', [
            'client_id' => $config['client_id'], 'client_secret' => $config['client_secret'],
            'code' => $code, 'grant_type' => 'authorization_code',
            'redirect_uri' => $this->redirectUri('google', $config),
        ])->throw()->json('access_token');
        if (! $token) throw new \RuntimeException('Google access token missing.');
        return Http::withToken($token)->acceptJson()->timeout(10)
            ->get('https://openidconnect.googleapis.com/v1/userinfo')->throw()->json();
    }

    private function facebookProfile(string $code): array
    {
        $config = config('social.facebook');
        $token = Http::acceptJson()->timeout(10)->get('https://graph.facebook.com/oauth/access_token', [
            'client_id' => $config['client_id'], 'client_secret' => $config['client_secret'],
            'redirect_uri' => $this->redirectUri('facebook', $config), 'code' => $code,
        ])->throw()->json('access_token');
        if (! $token) throw new \RuntimeException('Facebook access token missing.');
        return Http::withToken($token)->acceptJson()->timeout(10)
            ->get('https://graph.facebook.com/me', ['fields' => 'id,name,email,picture.type(large)'])
            ->throw()->json();
    }


    private function snapchatProfile(string $code): array
    {
        $config = config('social.snapchat');

        $token = Http::asForm()->post('https://accounts.snapchat.com/accounts/oauth2/token', [
            'client_id' => $config['client_id'],
            'client_secret' => $config['client_secret'],
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $this->redirectUri('snapchat', $config),
        ])->throw()->json();

        return Http::withToken($token['access_token'])
            ->get('https://kit.snapchat.com/v1/me')
            ->throw()
            ->json();
    }

    private function appleProfile(string $code): array
    {
        throw new \RuntimeException('Apple login requires JWT verification setup.');
    }

    private function configured(array $config): bool
    {
        return filter_var($config['enabled'] ?? false, FILTER_VALIDATE_BOOL)
            && filled($config['client_id'] ?? null) && filled($config['client_secret'] ?? null);
    }

    private function redirectUri(string $provider, array $config): string
    {
        return filled($config['redirect'] ?? null)
            ? (string) $config['redirect'] : route('social.callback', ['provider' => $provider]);
    }

    private function audit(Request $request, ?User $user, string $event, ?string $identifier, array $metadata): void
    {
        try {
            if (! Schema::hasTable('login_audits')) return;
            LoginAudit::create([
                'user_id' => $user?->id, 'email_or_identifier' => $identifier,
                'event_type' => $event, 'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
                'is_suspicious' => false, 'metadata' => $metadata, 'occurred_at' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
