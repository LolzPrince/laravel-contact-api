<?php

use App\Exceptions\ApiExceptionHandler;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, $request) {
            foreach (ApiExceptionHandler::$handlers as $type => $method) {
                if ($e instanceof $type) {
                    return (new ApiExceptionHandler)->{$method}($e, $request);
                }
            }

            // Все остальные ошибки
            return ApiExceptionHandler::errorResponse(
                message: 'Внутренняя ошибка сервера',
                errors: ['тип' => get_class($e)],
                code: 500
            );
        });
    })
    ->create();
