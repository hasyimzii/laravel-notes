<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

if (! function_exists('respondWithData')) {
    function respondWithData($data, $message = null)
    {
        if ($message) {
            $payload['message'] = $message;
        }

        $payload['data'] = $data;

        return response()->json($payload, Response::HTTP_OK);
    }
}

if (! function_exists('respondWithMessage')) {
    function respondWithMessage(string $message, int $statusCode = Response::HTTP_OK)
    {
        return response()->json([
            'message' => $message,
        ], $statusCode);
    }
}

if (! function_exists('respondError')) {
    function respondError($error, $statusCode = Response::HTTP_BAD_REQUEST)
    {
        return response()->json([
            'error' => $error,
        ], $statusCode);
    }
}

if (! function_exists('respondValidation')) {
    function respondValidation($field, $error)
    {
        return response()->json([
            'message' => $error,
            'errors' => [
                $field => [
                    $error
                ],
            ],
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}


if (!function_exists('storageAsset')) {
    function storageAsset($value)
    {
        if ($value == null) {
            return;
        }

        return asset(Storage::url($value));
    }
}

if (!function_exists('phoneFormat')) {
    function phoneFormat($raw)
    {
        if ($raw === null) return null;

        // 1) strip everything except + and digits
        $s = preg_replace('/[^0-9+]/', '', $raw) ?? '';

        if ($s === '') return null;

        // 2) remove leading 00 (some intl formats use 00)
        $s = preg_replace('/^00+/', '+', $s);

        // 3) if starts with +62 -> keep; ensure only one +
        if (preg_match('/^\+62\d+$/', $s)) return $s;

        // 4) if starts with 62 (no +) -> add +
        if (preg_match('/^62\d+$/', $s)) return '+'.$s;

        // 5) if starts with 0 -> replace leading 0 with +62
        if (preg_match('/^0\d+$/', $s)) return '+62'.substr($s, 1);

        // 6) if starts with 8 (missing leading 0) -> assume mobile, add +62
        if (preg_match('/^8\d+$/', $s)) return '+62'.$s;

        return null;
    }
}