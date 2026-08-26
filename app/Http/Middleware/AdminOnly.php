<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->role !== 'admin') {
            if (! $request->expectsJson()) {
                return redirect()
                    ->route('admin.login')
                    ->withErrors([
                        'email' => 'Akses ditolak, khusus admin.',
                    ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak, khusus admin',
            ], 403);
        }

        return $next($request);
    }
}