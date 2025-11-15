<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(401);
        }

        $map = [
            'admin' => User::ROLE_ADMIN,
            'guru' => User::ROLE_TEACHER,
            'teacher' => User::ROLE_TEACHER,
            'siswa' => User::ROLE_STUDENT,
            'student' => User::ROLE_STUDENT,
            'orang_tua' => User::ROLE_PARENT,
            'orang-tua' => User::ROLE_PARENT,
            'parent' => User::ROLE_PARENT,
        ];

        $allowed = collect($roles)
            ->map(fn($r) => $map[$r] ?? $r)
            ->filter()
            ->values()
            ->all();

        if (!in_array($user->role, $allowed, true)) {
            abort(403);
        }

        return $next($request);
    }
}
