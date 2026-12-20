<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffRole
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, [UserRole::Admin, UserRole::Barista], true)) {
            abort(403, 'Доступ разрешён только сотрудникам кофейни.');
        }

        return $next($request);
    }
}
