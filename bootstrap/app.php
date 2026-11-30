<?php

use App\Http\Middleware\EnsureAccountIsUsable;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SanitizeRichTextInput;
use App\Http\Middleware\ValidateSponsorMagicLink;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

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
        $exceptions->render(function (Throwable $exception, Request $request) {
            // Keep normal browser redirects and API error responses unchanged.
            if ($request->expectsJson()
                || $exception instanceof AuthenticationException
                || $exception instanceof ValidationException) {
                return null;
            }

            $status = $exception instanceof HttpExceptionInterface
                ? $exception->getStatusCode()
                : 500;

            if ($status < 400) {
                return null;
            }

            $view = view()->exists('errors.'.$status)
                ? 'errors.'.$status
                : ($status < 500 ? 'errors.4xx' : 'errors.5xx');

            return response()->view($view, ['status' => $status], $status);
        });
    })->create();
