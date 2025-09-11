<?php

namespace App\Services;

use App\Http\Helpers\ConfigContext;
use App\Models\TbOs;
use App\Models\TbOsItem;
use App\Models\TbOsObjetoOs;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpdateOrderService
{
    private $request;
    private $id;
    private $user;

    public function __construct(Request $request, int $id)
    {
        $this->request = $request;
        $this->id = $id;
        $this->user = Auth::guard('api')->user();
        $this->run();
    }

    private function run()
    {
        $tbOs = TbOs::find($this->id);
        $tbOsObject = TbOsObjetoOs::find($this->id);

        if (is_null($tbOs)) {
            throw new \Exception("Ordem de Serviço não encontrada", Response::HTTP_NOT_FOUND);
        }

        $tbOsCopy = json_decode($tbOs);

        if ($this->user->CARGO != ConfigContext::GERENTE && !$this->user->CAN_REABRIR_OS) {
            if ($tbOsCopy->ID_STATUS == 9 || $tbOsCopy->ID_STATUS == 12) {
                throw new \Exception("Ordem de Serviço já encerrada. Não é possível atualizar.", Response::HTTP_BAD_REQUEST);
            }
        }

        $this->checkObservationsToSave($tbOsCopy);

        $tbOs->update($this->getTbOs());
        $tbOs->save();

        if (!is_null($tbOsObject)) {
            $tbOsObject->update($this->getTbObjectOs());
            $tbOsObject->save();
        } else {
            $tbOsObjectOsArray['ID_OS'] = $this->id;
            DB::table('TB_OS_OBJETO_OS')->insert($tbOsObjectOsArray);
        }

        $this->handleItems();

        DB::commit();
    }

    private function checkObservationsToSave($tbOs)
    {
        $obsToSave = $this->request->OBSERVACAO;
        $obsToSave = explode(TbOs::SEPARADOR_OBS, $obsToSave);

        $obsSaved = $tbOs->OBSERVACAO;
        $obsSaved = explode(TbOs::SEPARADOR_OBS, $tbOs->OBSERVACAO);


        if (count($obsSaved) > 1) {
            $obsToSavedAtendente = $obsToSave[0];
            $obsToSavedTecnico = $obsToSave[1];

            $obsSavedAtendente = $obsSaved[0];
            $obsSavedTecnico = $obsSaved[1];

            $obsSavedAtendente = preg_replace('/[^a-z0-9]/i', '', $obsSavedAtendente);
            $obsToSavedAtendente = preg_replace('/[^a-z0-9]/i', '', $obsToSavedAtendente);
            $obsSavedTecnico = preg_replace('/[^a-z0-9]/i', '', $obsSavedTecnico);
            $obsToSavedTecnico = preg_replace('/[^a-z0-9]/i', '', $obsToSavedTecnico);

            if ($this->user->CARGO == ConfigContext::ATENDENTE) {
                if ($obsSavedTecnico != $obsToSavedTecnico) {
                    throw new \Exception("Você não pode efetuar alteração nas observações do técnico.", Response::HTTP_BAD_REQUEST);
                }
            }

            if ($this->user->CARGO == ConfigContext::TECNICO) {
                // Se o tecnico for o atendente da OS
                if ($tbOs->ID_VENDEDOR !== $this->user->ID_FUNCIONARIO && $obsToSavedAtendente != $obsSavedAtendente) {
                    throw new \Exception("Você não pode efetuar alteração nas observações do atendente.", Response::HTTP_BAD_REQUEST);
                }
            }
        }
    }

    private function getTbOs()
    {
        return [
            'ID_STATUS' => $this->request->ID_STATUS,
            'OBSERVACAO' => trim($this->request->OBSERVACAO),
            'ID_TECNICO_RESP' => $this->request->ID_TECNICO_RESP,
        ];
    }

    private function getTbObjectOs()
    {
        return [
            'ID_OBJETO' => intval($this->request->ID_OBJETO),
            'DEFEITO' => trim($this->request->DEFEITO),
            'IDENT1' => trim($this->request->IDENT1),
            'IDENT2' => trim($this->request->IDENT2),
            'IDENT3' => trim($this->request->IDENT3),
            'IDENT4' => trim($this->request->IDENT4),
        ];
    }

    private function handleItems()
    {
        $arrayUpdate = [];
        $arrayInsert = [];


        if (isset($this->request->ITEMS) && count($this->request->ITEMS) > 0) {
            foreach ($this->request->ITEMS as $item) {

                $item["QTD_ITEM"] = strval($item['QTD_ITEM']);
                $item["VLR_UNIT"] = doubleval($item['VLR_UNIT']);
                $item["VLR_TOTAL"] = doubleval($item['VLR_TOTAL']);

                if (isset($item["ID_ITEMOS"])) {
                    $arrayUpdate[] = $item;
                } else {
                    $arrayInsert[] = $item;
                }
            }
        }

        $this->updateItems($arrayUpdate);
        $this->inserItems($arrayInsert);
    }


    private function updateItems($arrayUpdate)
    {
        if (count($arrayUpdate) > 0) {
            foreach ($arrayUpdate as $item) {
                $itemOs = TbOsItem::find($item["ID_ITEMOS"]);
                $itemOs->update([
                    "ID_FUNCIONARIO" =>  $item['ID_FUNCIONARIO'],
                    "QTD_ITEM" => $item['QTD_ITEM'],
                    "VLR_UNIT" =>  $item['VLR_UNIT'],
                    "VLR_TOTAL" =>  $item['VLR_TOTAL']
                ]);
            }
        }
    }

    private function inserItems($arrayInsert)
    {
        if (count($arrayInsert) > 0) {
            foreach ($arrayInsert as $item) {
                DB::table('TB_OS_ITEM')->insert([
                    'ID_ITEMOS' => "0",
                    'ID_OS' => $this->id,
                    'ID_IDENTIFICADOR' => $item['ID_IDENTIFICADOR'],
                    'ID_FUNCIONARIO' => $item['ID_FUNCIONARIO'],
                    'ITEM_CANCEL' => 'N',
                    'QTD_ITEM' => $item['QTD_ITEM'],
                    'VLR_UNIT' => $item['VLR_UNIT'],
                    'VLR_TOTAL' => $item['VLR_TOTAL'],
                    'VLR_DESC' => 0.0000,
                    'DT_LACTO' => date("d.m.Y"),
                    'CASAS_QTD' => 2,
                    'CASAS_VLR' => 2,
                    'ST' => 'T',
                    'DT_ITEM' => date("d.m.Y"),
                    'HR_ITEM' => date("H:i:s")
                ]);
            }
        }
    }
}
