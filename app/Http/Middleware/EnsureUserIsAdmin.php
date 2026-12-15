<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se está autenticado e se é administrador
        if (auth()->check() && auth()->user()->is_admin) {
            return $next($request);
        }

        // Se não for admin, bloqueia o acesso com o código 403
        abort(403, 'Acesso não autorizado.');
    }
}
