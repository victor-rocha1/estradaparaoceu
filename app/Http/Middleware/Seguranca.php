<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/** Vale para toda resposta: HTTPS em produção, cabeçalhos de proteção e o painel fora de buscadores e cache. */
class Seguranca
{
    public function handle(Request $request, Closure $next): Response
    {
        $producao = app()->isProduction();
        if ($producao && ! $request->isSecure()) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        $nonce = Vite::useCspNonce();
        $resposta = $next($request);

        header_remove('X-Powered-By'); // a versão do PHP não interessa a ninguém de fora
        $resposta->headers->add([
            'Content-Security-Policy' => implode('; ', [
                "default-src 'self'",
                "script-src 'self' 'nonce-$nonce'",
                "style-src 'self' 'unsafe-inline'", // o visual usa medidas no próprio elemento
                "img-src 'self' data: blob:",
                "object-src 'none'",
                "base-uri 'self'",
                "form-action 'self'",
                "frame-ancestors 'self'", // a prévia do painel abre o site em um quadro
            ]),
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        ]);
        if ($producao) {
            $resposta->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }
        if ($request->is('admin', 'admin/*')) {
            $resposta->headers->set('X-Robots-Tag', 'noindex, nofollow');
            $resposta->headers->set('Cache-Control', 'no-store, private');
        }

        return $resposta;
    }
}
