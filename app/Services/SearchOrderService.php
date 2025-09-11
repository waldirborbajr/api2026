<?php

namespace App\Services;

use App\Http\Helpers\Utils;
use App\Models\TbOsAssinatura;
use App\Models\TbOsItem;
use App\Models\VOs;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SearchOrderService
{
    private $request;

    const FIELDS = [
        'ID_OS', 'CLIENTE', 'CNPJ_CPF', 'ID_STATUS', 'DESCRICAO', 'IDENT2', 'DT_OS', 'EMAIL_CONT', 'VLR_TOTAL'
    ];

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function get()
    {

        $tipo = $this->request->tipo;
        $valor = trim($this->request->valor);
        $dataInicio = $this->request->inicio;
        $dataFim = $this->request->fim;
        $data = null;



        if ($this->request->filled('has_value')) {
        } else {
            switch ($tipo) {
                case VOs::NOME:
                    $data = $this->searchByName($valor);
                    break;
                case VOs::DOCUMENTO:
                    $data = $this->searchByDocument($valor);
                    break;
                case VOs::SERIAL:
                    $data = $this->searchSerial($valor);
                    break;
                case VOs::EMAIL:
                    $data = $this->searchEmail($valor);
                    break;
                case VOs::OBS:
                    $data = $this->searchByObs($valor);
                    break;
                default:
                    $data = $this->searchById($valor);
            }
        }




        return $this->sanitizeData($data);
    }

    private function sanitizeData($data)
    {
        $finalArray = [];

        if (!is_null($data) && count($data) > 0) {

            foreach ($data as $os) {
                $objOs = json_decode($os);
                $objOs->DT_OS = Carbon::parse($objOs->DT_OS)->format('d/m/Y');
                $objOs->ASSINATURAS  = $this->getAssinatura($objOs->ID_OS);
                $objOs->VLR_TOTAL = "R$ " . number_format($objOs->VLR_TOTAL, 2, ',', '.');
                $finalArray[] = $objOs;
            }
        }

        return $finalArray;
    }

    private function getAssinatura($idOs)
    {
        $assinaturas = TbOsAssinatura::where('ID_OS', $idOs)->first();

        if ($assinaturas) {
            $assinaturas = json_decode($assinaturas);
            return [
                'ENTRADA' => $assinaturas->ENTRADA ? env('APP_URL_2') . "/storage/" . $assinaturas->ENTRADA : null,
                'RETIRADA' => $assinaturas->RETIRADA ? env('APP_URL_2') . "/storage/" . $assinaturas->RETIRADA : null,
                'OS' => $assinaturas->OS  ? env('APP_URL_2') . "/storage/" . $assinaturas->OS : null,
                'URL_NFE' => $assinaturas->URL_NFE  ? env('APP_URL_2') . "/storage/" . $assinaturas->URL_NFE : null,
            ];
        } else {
            return null;
        }
    }

    private function searchByName($valor)
    {
        $data = VOs::select(self::FIELDS)
            ->leftJoin('V_CLIENTES_RESUMO', 'V_OS.ID_CLIENTE', '=', 'V_CLIENTES_RESUMO.ID_CLIENTE')
            ->where('V_OS.CLIENTE', 'LIKE', '%' . utf8_decode($valor) . '%')
            ->orderBy('ID_OS', 'DESC')
            ->get();

        return $data;
    }

    private function searchByDocument($valor)
    {
        $valor = preg_replace("/\D/", '', $valor);

        if (strlen($valor) == 11)
            $valor = Utils::formatarCpf($valor);

        if (strlen($valor) == 14)
            $valor = Utils::formatarCnpj($valor);

        if (!Utils::validarDocumento($valor)) {
            throw new Exception("Documento inválido", Response::HTTP_BAD_REQUEST);
        }

        $data = VOs::select(self::FIELDS)
            ->leftJoin('V_CLIENTES_RESUMO', 'V_OS.ID_CLIENTE', '=', 'V_CLIENTES_RESUMO.ID_CLIENTE')
            ->where('V_OS.CNPJ_CPF', $valor)
            ->orderBy('ID_OS', 'DESC')
            ->get();

        return $data;
    }

    private function searchSerial($valor)
    {
        $data = VOs::select(self::FIELDS)
            ->leftJoin('V_CLIENTES_RESUMO', 'V_OS.ID_CLIENTE', '=', 'V_CLIENTES_RESUMO.ID_CLIENTE')
            ->where('V_OS.IDENT2', $valor)
            ->orderBy('ID_OS', 'DESC')
            ->get();

        return $data;
    }

    private function searchEmail($valor)
    {
        $data = VOs::select(self::FIELDS)
            ->leftJoin('V_CLIENTES_RESUMO', 'V_OS.ID_CLIENTE', '=', 'V_CLIENTES_RESUMO.ID_CLIENTE')
            ->where('V_CLIENTES_RESUMO.EMAIL_CONT', $valor)
            ->orderBy('ID_OS', 'DESC')
            ->get();
        return $data;
    }

    private function hasValue()
    {
        $data = VOs::select('ID_OS', 'CLIENTE', 'CNPJ_CPF', 'ID_STATUS', 'DESCRICAO', 'IDENT2', 'DT_OS', 'EMAIL_CONT')
            ->leftJoin('V_CLIENTES_RESUMO', 'V_OS.ID_CLIENTE', '=', 'V_CLIENTES_RESUMO.ID_CLIENTE')
            ->where('VLR_TOTAL', '>', 0)
            ->orderBy('ID_OS', 'DESC')
            ->get();

        return $data;
    }

    private function searchByObs($valor)
    {
        $data = VOs::select(self::FIELDS)
            ->leftJoin('V_CLIENTES_RESUMO', 'V_OS.ID_CLIENTE', '=', 'V_CLIENTES_RESUMO.ID_CLIENTE')
            ->where('V_OS.IDENT2', $valor)
            ->orderBy('ID_OS', 'DESC')
            ->get();

        return $data;
    }

    private function searchById($id)
    {
        $data = VOs::select(self::FIELDS)
            ->leftJoin('V_CLIENTES_RESUMO', 'V_OS.ID_CLIENTE', '=', 'V_CLIENTES_RESUMO.ID_CLIENTE')
            ->where('V_OS.ID_OS', $id)
            ->orderBy('ID_OS', 'DESC')
            ->get();

        return $data;
    }
}
