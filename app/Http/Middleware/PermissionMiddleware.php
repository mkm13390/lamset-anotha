<?php

namespace App\Http\Middleware;

use App\Services\PermissionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    public function __construct(private readonly PermissionService $permissions)
    {
    }

    /**
     * المدير يمر دائماً، وغيره يمر فقط إذا مُنح الصلاحية المطلوبة.
     *
     * مثال: ->middleware('permission:sales.edit')
     */
    public function handle(Request $request, Closure $next, string $code): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            abort(403, 'هذا الحساب غير مفعّل.');
        }

        if ($user->role !== 'admin' && ! $this->permissions->can($user, $code)) {
            abort(403, 'ليس لديك صلاحية لتنفيذ هذا الإجراء.');
        }

        return $next($request);
    }
}
