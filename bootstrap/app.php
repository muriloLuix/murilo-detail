<?php

use App\Http\Middleware\EnforceCanonicalHost;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Consolida o domínio canônico (www vs. sem www) para o Google não
        // indexar o site como dois sites diferentes. Ver a classe para detalhes.
        $middleware->prepend(EnforceCanonicalHost::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
