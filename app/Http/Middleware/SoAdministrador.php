<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Confere a permissão a cada página: quem for desativado perde o acesso na hora. */
class SoAdministrador
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->podeUsarPainel()) {
            return $next($request);
        }

        if ($request->user()) {
            Auth::logout();
            $request->session()->invalidate();
        }

        return redirect()->guest(route('painel.entrar'));
    }
}
