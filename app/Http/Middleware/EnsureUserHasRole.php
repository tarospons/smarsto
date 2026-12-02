<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login', [
                'redirect' => $request->getRequestUri(),
            ]);
        }

        if ($user->role !== $role) {
            if ($request->expectsJson()) {
                abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
            }

            if ($user->isCashier()) {
                return redirect()->route('cashier.dashboard')
                    ->with('warning', 'Halaman tersebut khusus untuk akun Member.');
            }

            return redirect()->route('home')
                ->with('warning', 'Anda tidak memiliki akses ke halaman operasional Kasir.');
        }

        return $next($request);
    }
}
