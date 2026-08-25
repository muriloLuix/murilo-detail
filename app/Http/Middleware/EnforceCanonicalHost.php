<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Redireciona (301) qualquer variação de host para o host canônico definido em APP_URL.
 *
 * Motivo: o Google trata www.dominio.com.br e dominio.com.br como sites diferentes.
 * Com o domínio dividido, os resultados aparecem soltos na busca em vez de um
 * resultado principal com sitelinks. Um único host canônico consolida os sinais.
 *
 * Escopo deliberadamente limitado:
 * - só age quando o host da requisição difere do host canônico (nunca há loop,
 *   porque o destino sempre tem host diferente da origem);
 * - NÃO força http -> https quando o host já está correto. Redirecionar por
 *   esquema aqui causaria loop infinito atrás de proxy/CDN sem TrustProxies
 *   configurado. O HTTPS deve ser forçado na hospedagem/CDN.
 */
class EnforceCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $canonical = (string) config('business.site_url');

        $host = parse_url($canonical, PHP_URL_HOST);
        $scheme = parse_url($canonical, PHP_URL_SCHEME) ?: 'https';

        // Sem domínio real configurado (dev local) — não faz nada.
        if (! is_string($host) || $host === '' || in_array($host, ['localhost', '127.0.0.1'], true)) {
            return $next($request);
        }

        // Nunca redirecionar POST/PUT/DELETE: perderia o corpo da requisição.
        if (! $request->isMethodSafe()) {
            return $next($request);
        }

        if (strcasecmp($request->getHost(), $host) === 0) {
            return $next($request);
        }

        return redirect()->away($scheme.'://'.$host.$request->getRequestUri(), 301);
    }
}
