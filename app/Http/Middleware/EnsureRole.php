<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = $request->user()?->role;
        if ($role === 'peminjam') {
            $role = 'siswa';
        }

        abort_unless(
            $role && in_array($role, $roles, true),
            Response::HTTP_FORBIDDEN
        );

        return $next($request);
    }
}
