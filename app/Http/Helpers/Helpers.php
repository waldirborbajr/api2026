<?php

use Illuminate\Http\Response;

if (!function_exists('isDev')) {

    function isDev()
    {
        return env('APP_ENV') == 'local';
    }
}

if (!function_exists('success')) {

    function success($data, $code = Response::HTTP_OK)
    {
        return response()->json(
            ['data' => $data,],
            $code
        );
    }
}

if (!function_exists('error')) {

    function error($message, $code = Response::HTTP_INTERNAL_SERVER_ERROR)
    {
        $codes = [
            Response::HTTP_INTERNAL_SERVER_ERROR,
            Response::HTTP_BAD_REQUEST,
            Response::HTTP_NOT_FOUND,
            Response::HTTP_UNAUTHORIZED,
        ];


        $code = in_array($code, $codes) ? $code : Response::HTTP_INTERNAL_SERVER_ERROR;

        return response()->json(
            [
                'message' => $message
            ],
            $code
        );
    }
}
