<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            Log::channel('security')->warning('Tentativa de acesso ao painel admin', [
                'user_id' => auth()->id(),
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
            ]);
            abort(403, 'Acesso não autorizado. Você precisa ser administrador.');
        }
        return $next($request);
    }
}