<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
        'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
    ]);

    $middleware->redirectGuestsTo(
        fn (Request $request) => $request->is('api/*') ? null : route('login')
    );
})
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('api/*') || $request->expectsJson());

        $exceptions->render(fn (ValidationException $e) => response()->json([

            'message' => 'Los datos enviados no son válidos.',
            'errors' => $e->errors(),
        ], 422));

        $exceptions->render(fn (AuthenticationException $e) => response()->json([
            'message' => 'No autenticado.',
        ], 401));

        $exceptions->render(fn (AuthorizationException|AccessDeniedHttpException|UnauthorizedException $e) => response()->json([
            'message' => 'No tienes permiso para esta acción.',
        ], 403));

        $exceptions->render(fn (ModelNotFoundException|NotFoundHttpException $e) => response()->json([
            'message' => 'Recurso no encontrado.',
        ], 404));

        $exceptions->render(fn (TooManyRequestsHttpException $e) => response()->json([
            'message' => 'Demasiados intentos. Intenta más tarde.',
        ], 429));
    })->create();