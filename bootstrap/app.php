<?php

use App\Http\Middleware\EnsureAccountIsUsable;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SanitizeRichTextInput;
use App\Http\Middleware\ValidateSponsorMagicLink;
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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [SanitizeRichTextInput::class]);
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();

            return match (true) {
                $user?->hasRole('super_admin') => route('admin.dashboard'),
                $user?->hasRole('ormawa') => route('ormawa.dashboard'),
                $user?->hasRole('sponsor') => route('sponsor.dashboard'),
                default => route('home'),
            };
        });

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'sponsor.magic' => ValidateSponsorMagicLink::class,
            'account.usable' => EnsureAccountIsUsable::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
