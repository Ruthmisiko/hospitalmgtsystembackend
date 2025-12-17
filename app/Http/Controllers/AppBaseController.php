<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

class AppBaseController extends BaseController
{
    /**
     * Send a successful response.
     */
    public function sendResponse($result, $message): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ], 200);
    }

    /**
     * Send a response with a customized structure.
     */
    public function sendCustomResponse($result, $message, $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ], $code);
    }

    /**
     * Send an error response.
     */
    public function sendError($error, $code = 404, $errorsArray = []): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if (!empty($errorsArray)) {
            $response['errors'] = $errorsArray;
        }

        return response()->json($response, $code);
    }

    /**
     * Send a success message only (no data).
     */
    public function sendSuccess($message): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
        ], 200);
    }
}
