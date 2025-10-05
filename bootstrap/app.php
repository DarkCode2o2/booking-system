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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(function($request) {
            if ($request->is('doctor/*')) {
                return '/doctor-login';
            } elseif ($request->is('admin/*') || $request->is('doctors/*') || $request->is('patients/*') || $request->is('specialities')) {
                return '/admin-login';
            }
            return '/patient-login';
            
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
