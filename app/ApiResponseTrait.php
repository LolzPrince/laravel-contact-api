<?php

namespace App;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    public function successResponse($data, $message, $code = 200): JsonResponse
    {
        return response()->json(
            [
                'status' => 'success',
                'data' => $data,
                'message' => $message
            ], $code
        );
    }
    public function errorResponse($message, $errors, $code = 400): JsonResponse
    {
        return response()->json(
            [
                'status' => 'error',
                'errors' => $errors,
                'message' => $message
            ], $code);
    }
}
