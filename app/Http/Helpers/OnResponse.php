<?php

namespace App\Http\Helpers;

class OnResponse
{

    const ERROR_MESSAGE = 'Houve um erro inesperado. Tente novamente mais tarde.';

    static public function success($data, $msg = 'Sucesso na requisição.')
    {
        return response()->json([
            'message' => $msg,
            'data' => $data,
        ], 200);
    }

    static public function error($error = null, $msg = 'Um erro inesperado ocorreu. Tente mais tarde.')
    {
        return response()->json([
            'error' => $error,
            'message' => $msg,
        ], 500);
    }

    static public function bad($msg)
    {
        return response()->json([
            'message' => $msg,
            'data' => [],
        ], 400);
    }

    static public function not_found($msg)
    {
        return response()->json([
            'message' => $msg,
            'data' => [],
        ], 404);
    }

    static public function not_authorized($msg)
    {
        return response()->json([
            'message' => $msg,
            'data' => [],
        ], 401);
    }
}
