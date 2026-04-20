<?php

namespace App\Helpers;


use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success($data = null, int $code = 200): JsonResponse
    {
        return response()->json([
            'code' => $code,
            'status' => 'success',
            'data' => $data
        ], $code);
    }

    public static function error(string $message = 'Something went wrong', int $code = 400,$errors=null): JsonResponse
    {
        return response()->json([
            'code' => $code,
            'status' => 'error',
            'message' => $message,
            'error' => $errors
        ], $code);
    }
}
