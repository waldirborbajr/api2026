<?php


namespace App\Services;

use App\Http\Helpers\Utils;
use App\Models\TbCidadeSis;
use App\Models\TbCliente;
use App\Models\TbCliPf;
use App\Models\TbCliPj;
use App\Models\TbOsBackup;
use App\Models\TbOsItem;
use App\Models\VFuncionarios;
use App\Models\VFuncTecnico;
use App\Models\VOs;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShowOrderServiceById
{
    private $id;
    private $os;

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function get()
    {
        $os = VOs::find($this->id);
        if (is_null($os))
            throw new \Exception("Ordem de serviço não encontrada", Response::HTTP_NOT_FOUND);

        $this->os = json_decode($os);

        $this->getItems();
        $this->getBackupInfo();
        $this->getTechnichian();
        $this->searchIdRepair();

        if (request('search_seriais') == 'true') {
            $this->searchNewSerial();
            $this->searchOldSerial();
            $this->searchNewImei();
            $this->searchOldImei();
        }


        $this->os->VLR_TOTAL = number_format($this->os->VLR_TOTAL, 2);
        $this->os->DT_OS = Utils::formatDate($this->os->DT_OS);

        return [
            'OS' => $this->os,
            'CLIENTE' => $this->getCustomer()
        ];
    }

    private function searchNewSerial()
    {
        $obs = Str::upper($this->os->OBSERVACAO);

        preg_match('/SERIAL NOVO DISPLAY: [A-z0-9]{1,}/', $obs, $serial);
        preg_match('/SERIAL NOVO: [A-z0-9]{1,}/', $obs, $serial2);
        preg_match('/SERIAL NOVO [A-z0-9]{1,}/', $obs, $serial3);
        preg_match('/SERIAL NOVO:[A-z0-9]{1,}/', $obs, $serial4);
        preg_match('/SERIAL NOVO KGB:[A-z0-9]{1,}/', $obs, $serial5);

        $all = array_merge($serial, $serial2, $serial3, $serial4, $serial5);


        foreach ($all as $value) {
            if (!is_null($value) && $value !== '') {
                $this->os->SERIAL_NOVO = $value;
            }
        }
    }

    private function searchOldSerial()
    {
        $obs = Str::upper($this->os->OBSERVACAO);

        preg_match('/SERIAL ANTIGO DISPLAY: [A-z0-9]{1,}/', $obs, $serial);
        preg_match('/SERIAL ANTIGO: [A-z0-9]{1,}/', $obs, $serial2);
        preg_match('/SERIAL ANTIGO [A-z0-9]{1,}/', $obs, $serial3);
        preg_match('/SERIAL ANTIGO:[A-z0-9]{1,}/', $obs, $serial4);
        preg_match('/SERIAL ANTIGO KBB: [A-z0-9]{1,}/', $obs, $serial5);


        $all = array_merge($serial, $serial2, $serial3, $serial4, $serial5);

        foreach ($all as $value) {
            if (!is_null($value) && $value !== '') {
                $this->os->SERIAL_ANTIGO = $value;
            }
        }
    }

    private function searchNewImei()
    {
        $obs = Str::upper($this->os->OBSERVACAO);
        preg_match('/IMEI NOVO: [A-z0-9]{1,}/', $obs, $serial);
        preg_match('/IMEI NOVO:[A-z0-9]{1,}/', $obs, $serial2);
        preg_match('/IMEI NOVO [A-z0-9]{1,}/', $obs, $serial3);
        preg_match('/IMEI NOVO KGB: [A-z0-9]{1,}/', $obs, $serial4);

        $all = array_merge($serial, $serial2, $serial3, $serial4);

        foreach ($all as $value) {
            if (!is_null($value) && $value !== '') {
                $this->os->IMEI_NOVO = $value;
            }
        }
    }

    private function searchOldImei()
    {
        $obs = Str::upper($this->os->OBSERVACAO);
        preg_match('/IMEI ANTIGO: [A-z0-9]{1,}/', $obs, $serial);
        preg_match('/IMEI ANTIGO:[A-z0-9]{1,}/', $obs, $serial2);
        preg_match('/IMEI ANTIGO [A-z0-9]{1,}/', $obs, $serial3);
        preg_match('/IMEI ANTIGO KGB: [A-z0-9]{1,}/', $obs, $serial4);

        $all = array_merge($serial, $serial2, $serial3, $serial4);

        foreach ($all as $value) {
            if (!is_null($value) && $value !== '') {
                $this->os->IMEI_ANTIGO = $value;
            }
        }
    }


    private function getCustomer()
    {
        $cliente = TbCliente::find($this->os->ID_CLIENTE);

        $cliente->getDocumento();
        $cliente = json_decode($cliente);

        $cliente->DT_CADASTRO = Utils::formatDate($cliente->DT_CADASTRO);
        $cliente->ENDERECO = TbCidadeSis::find($cliente->ID_CIDADE);

        $documento = TbCliPf::find($cliente->ID_CLIENTE);

        if (!empty($documento)) {
            $documento = json_decode($documento);
            $documento->DOCUMENTO_CPF_CNPJ = $documento->CPF;
        } else {
            $documento = TbCliPj::find($cliente->ID_CLIENTE);
            $documento = json_decode($documento);
            $documento->DOCUMENTO_CPF_CNPJ = $documento->CNPJ;
        }

        $cliente->DOCUMENTO = $documento;

        return $cliente;
    }

    private function searchIdRepair()
    {
        preg_match('/G[0-9]{1,}/', $this->os->OBSERVACAO, $reparo_id);
        if (count($reparo_id) > 0) {
            $this->os->REPARO_URL = env('GSX_URL') . 'repairs/' . $reparo_id[0];
            $this->os->REPARO_ID = $reparo_id[0];
        }
    }


    private function getTechnichian()
    {
        $tecnico = VFuncionarios::find($this->os->ID_TECNICO_RESP);
        if (!is_null($tecnico)) {
            $tecnico = json_decode($tecnico);
            $this->os->NOME_TECNICO_RESP = $tecnico->APELIDO;
        }
    }

    private function getBackupInfo()
    {
        $this->os->BACKUP = TbOsBackup::where('ID_OS', $this->id)->first();
    }


    private function getItems()
    {
        $items = TbOsItem::join('TB_ESTOQUE', 'TB_OS_ITEM.ID_IDENTIFICADOR', '=', 'TB_ESTOQUE.ID_ESTOQUE')
            ->where('ID_OS', $this->id)
            ->get();

        $this->os->ITEMS = count($items->toArray()) === 0 ? [] : $this->formatItems($items->toArray());
    }

    private function formatItems($items)
    {
        foreach ($items as $index => $item) {
            $items[$index]["VLR_TOTAL"] = number_format($item["VLR_TOTAL"], 2);
            $items[$index]["VLR_UNIT"] = number_format($item["VLR_UNIT"], 2);
            $items[$index]["QTD_ITEM"] = $item["QTD_ITEM"];
            $funcionario = VFuncTecnico::find($item['ID_FUNCIONARIO']);
            if (!is_null($funcionario)) {
                $funcionario = json_decode($funcionario);
            }
            $items[$index]["FUNCIONARIO"] = $funcionario;
        }

        return $items;
    }
}
