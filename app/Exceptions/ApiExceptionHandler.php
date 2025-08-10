<?php

namespace App\Exceptions;

use App\ApiResponseTrait;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ApiExceptionHandler extends Exception
{
    use ApiResponseTrait;

    /**
     * Список поддерживаемых обработчиков.
     * Ключ — тип исключения, значение — метод-обработчик.
     */
    public static array $handlers = [
        ModelNotFoundException::class      => 'handleNotFoundException',
        NotFoundHttpException::class       => 'handleNotFoundException',
        MethodNotAllowedHttpException::class => 'handleMethodNotAllowedException',
    ];

    /**
     * Обработка "ресурс не найден".
     */
    public function handleNotFoundException(
        Throwable $e,
        Request $request
    ): JsonResponse {
        $this->logException($e, 'Ресурс не найден');

        $message = $e instanceof ModelNotFoundException
            ? 'Запрашиваемый ресурс не найден.'
            : "Запрашиваемый адрес '{$request->getRequestUri()}' не найден.";

        return self::errorResponse(
            message: $message,
            errors: [
                'type' => $this->getExceptionType($e),
                'time' => now()->toISOString()
            ],
            code: 404
        );
    }

    /**
     * Обработка "метод не разрешён".
     */
    public function handleMethodNotAllowedException(
        Throwable $e,
        Request $request
    ): JsonResponse {
        $this->logException($e, 'Метод не разрешён');

        return self::errorResponse(
            message: "Метод '{$request->method()}' не разрешён для данного маршрута.",
            errors: [
                'type' => $this->getExceptionType($e),
                'time' => now()->toISOString()
            ],
            code: 405
        );
    }

    /**
     * Получить короткое имя исключения.
     */
    private function getExceptionType(Throwable $e): string
    {
        return basename(str_replace('\\', '/', get_class($e)));
    }

    /**
     * Логирование исключений.
     */
    private function logException(Throwable $e, string $message, array $context = []): void
    {
        $logContext = array_merge([
            'исключение' => get_class($e),
            'сообщение'  => $e->getMessage(),
            'файл'       => $e->getFile(),
            'строка'     => $e->getLine(),
            'url'        => request()->fullUrl(),
            'метод'      => request()->method(),
            'ip'         => request()->ip(),
        ], $context);

        Log::warning($message, $logContext);
    }
}
