<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Only active admin/staff users holding a token issued with the 'staff' ability. Customer tokens never pass. */
class StaffAbility
{
    public function handle(Request $request, Closure $next): Response
    {
        $u = $request->user();

        $ok = $u
            && in_array($u->role, ['admin', 'staff'], true)
            && (!isset($u->is_active) || $u->is_active)
            && $u->tokenCan('staff');

        if (!$ok) {
            return response()->json(['ok' => false, 'message' => 'forbidden'], 403);
        }

        return $next($request);
    }
}
