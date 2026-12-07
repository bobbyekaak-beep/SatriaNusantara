<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware buatan sendiri: pembatas role admin (app/Http/Middleware/AdminOnly.php)
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminOnly::class,
        ]);

        // Tamu yang membuka halaman ber-middleware "auth" dialihkan ke halaman masuk
        $middleware->redirectGuestsTo(function (Request $request) {
            session()->flash('galat', 'Silakan masuk dulu untuk membuka halaman itu.');

            return '/masuk';
        });

        // Pengguna yang sudah login dan membuka halaman ber-middleware "guest" dialihkan ke beranda
        $middleware->redirectUsersTo('/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
