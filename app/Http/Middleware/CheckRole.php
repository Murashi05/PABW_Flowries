<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Jika role user ada di dalam daftar yang diperbolehkan
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Jika salah kamar, kembalikan ke halaman default masing-masing
        if ($user->role == 'pembeli') {
            return redirect()->route('user.home');
        } else {
            return redirect()->route('admin.dashboard');
        }
    }
}