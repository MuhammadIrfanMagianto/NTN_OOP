<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek untuk request API (JWT)
        if ($request->is('api/*') || $request->expectsJson()) {
            $user = auth('api')->user();
            if (!$user || $user->role !== 'admin') {
                return response()->json([
                    'message' => 'Forbidden. Hanya admin yang dapat mengelola katalog.',
                ], 403);
            }
            return $next($request);
        }

        // Cek untuk request Web (Session)
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin NTN Industries.');
        }

        return $next($request);
    }
}
