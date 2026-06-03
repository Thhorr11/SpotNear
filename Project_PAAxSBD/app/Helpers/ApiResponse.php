<?php

namespace App\Helpers;

class ApiResponse
{
    public static function success(
        mixed $data = null,
        string $message = 'Berhasil',
        int $statusCode = 200,
        mixed $meta = null
    ) {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'errors' => null,
            'meta' => $meta,
        ], $statusCode);
    }

    public static function error(
        string $message = 'Terjadi kesalahan',
        mixed $errors = null,
        int $statusCode = 400,
        mixed $meta = null
    ) {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'errors' => $errors,
            'meta' => $meta,
        ], $statusCode);
    }
}
