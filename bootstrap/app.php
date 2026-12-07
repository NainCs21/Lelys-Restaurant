<?php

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
      
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'location' => \App\Http\Middleware\SetLocation::class,
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'nocache' => \App\Http\Middleware\NoCachePaginasAuth::class,
        ]);

   
        $middleware->redirectUsersTo(fn () => auth()->user()?->isAdmin()
            ? url('/admin')
            : route('locations.index'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
      
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }

            $destino = $request->is('login') || $request->is('logout')
                ? route('login')
                : (url()->previous() ?: route('locations.index'));

            return redirect($destino)
                ->withInput($request->except(['password', 'password_confirmation', '_token']))
                ->with('status', 'Tu sesion expiro. Intenta de nuevo.');
        });
    })->create();