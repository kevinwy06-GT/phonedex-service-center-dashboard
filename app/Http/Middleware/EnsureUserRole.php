<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
   public function handle(Request $request, Closure $next, ...$roles): Response
{
    // Cek apakah user sudah login
    if (!$request->user()) {
        return redirect('login');
    }

    // Cek apakah role user ada di daftar yang diizinkan
    if (!in_array($request->user()->role, $roles)) {
        // Redirect ke dashboard jika bukan admin
        return redirect('/dashboard')->with('error', 'Anda tidak memiliki izin akses.');
    }

    return $next($request);
}
}
