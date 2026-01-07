<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdminProduk
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        // Check if user is logged in
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated - Silakan login terlebih dahulu'
            ], 401);
        }

        // Check if user is admin_produk or admin_user
        if (!in_array($user->role, ['admin_produk', 'admin_user'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Anda tidak memiliki akses ke fitur ini'
            ], 403);
        }

        return $next($request);
    }
}
