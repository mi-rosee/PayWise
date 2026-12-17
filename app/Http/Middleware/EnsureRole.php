<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Usage: ->middleware('role:admin') | 'role:admin,management' | 'role:employee' */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$groups)
    {
        $user = $request->user();
        abort_unless($user, 401);

        foreach ($groups as $group) {
            $allowed = match ($group) {
                'admin'      => $user->isAdmin(),
                'hr'         => $user->isHr(),
                'management' => $user->isManagement(),
                'employee'   => $user->ensureEmployeeProfile() !== null,
                default      => false,
            };
            if ($allowed) {
                return $next($request);
            }
        }

        abort(403, 'You do not have access to this page.');
    }
}