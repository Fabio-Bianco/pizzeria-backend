<?php

use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        $middleware->redirectGuestsTo(fn (): ?string => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (Request $request): bool => $request->is('api/*') || $request->expectsJson());

        $exceptions->render(fn (UniqueConstraintViolationException $e): JsonResponse => response()->json(
            ['message' => 'The resource conflicts with an existing one.'],
            409,
        ));

        $exceptions->render(function (QueryException $e): ?JsonResponse {
            $sqlState = $e->errorInfo[0] ?? null;
            $driverCode = $e->errorInfo[1] ?? null;
            $driverMessage = (string) ($e->errorInfo[2] ?? '');

            $isForeignKeyViolation = $sqlState === '23503'
                || $driverCode === 1451
                || ($driverCode === 19 && str_contains($driverMessage, 'FOREIGN KEY'));

            return $isForeignKeyViolation
                ? response()->json(['message' => 'The resource is in use and cannot be deleted.'], 409)
                : null;
        });
    })->create();
