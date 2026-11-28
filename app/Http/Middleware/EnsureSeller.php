<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSeller
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('seller')->user();

        if (!$user || $user->role !== 'seller' || !$user->is_active) {
            abort(403, 'Akses khusus penjual UMKM.');
        }

        return $next($request);
    }
}
