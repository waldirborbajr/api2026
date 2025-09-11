<?php

namespace App\Services;

use App\Models\VOs;
use Illuminate\Http\Response;

class OrderServiceFindSeriais
{
    private $id;

    public function __construct($id)
    {
        $this->id = $id;
    }


    public function get()
    {

        $os = VOs::find($this->id);

        if (is_null($os)) {
            throw new \Exception("Ordem de serviço não encontrada", Response::HTTP_NOT_FOUND);
        }

        $os = json_decode($os);

        // dd($os);


        preg_match('/Serial antigo: [a-zA-Z0-9]{5,50}/', $os->OBSERVACAO, $serial_antigo);
        preg_match('/Serial novo: [a-zA-Z0-9]{5,50}/', $os->OBSERVACAO, $serial_novo);
        preg_match('/IMEI antigo: [a-zA-Z0-9]{5,50}/', $os->OBSERVACAO, $imei_antigo);
        preg_match('/IMEI novo: [a-zA-Z0-9]{5,50}/', $os->OBSERVACAO, $imei_novo);

        dd([$serial_novo, $serial_antigo]);
    }
}
