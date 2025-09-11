<?php

namespace App\Services;

use App\Http\Controllers\MailController;
use App\Http\Helpers\ConfigContext;
use App\Http\Helpers\FileBase64;
use App\Http\Helpers\Utils;
use App\Models\TbCliente;
use App\Models\TbCliPf;
use App\Models\TbCliPj;
use App\Models\TbOs;
use App\Models\VOs;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateOrderService
{
    private $request;
    private $user;
    private $cliente;
    private $document;
    private $id;
    private $obs;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->user = Auth::guard('api')->user();
    }


    public function run()
    {
        $cliente = TbCliente::find($this->request->ID_CLIENTE);


        if (is_null($cliente))
            throw new Exception("Cliente não encontrado. Faça o cadastro do cliente.", Response::HTTP_NOT_FOUND);

        $this->cliente = json_decode($cliente);

        $tbOsControl = DB::table('TB_OS_CONTROL')
            ->where('ID_FUNCIONARIO', $this->user->ID_FUNCIONARIO)
            ->first();

        if (is_null($tbOsControl)) {
            throw new Exception("Você não possuí assinatura cadastrada. Entre em contato com o administrador.", Response::HTTP_NOT_FOUND);
        }

        $this->getDocument();
        $this->validateOsCreatedBefore();
        $this->generateId();

        $this->obs = trim($this->request->OBSERVACAO);

        if ($this->request->ORDER_TYPE == TbOs::TIPO_ASSISTENCIA) {
            $text = ConfigContext::getCompanyByShipTo($this->user->ID_SHIP);
            $this->obs = $this->obs . "\n\n<b>PRIVACIDADE DE DADOS (LEI N.o 13.853/2019)\nEm conformidade com a Lei Geral de Proteção de Dados Pessoais, informamos que os dados pessoais coletados e constantes na Ordem de Serviço serão tratados pela Omni Informatica Ltda, poderão ser compartilhados com o fabricante Apple sempre que necessário e com a finalidade de manutenção, reparo ou substituição do seu produto Apple e serão mantidos pelo prazo mínimo de 5 anos.\n\nDECLARAÇÃO DE CIÊNCIA E CONCORDÂNCIA\nDeclaro estar ciente e concordar que transcorridos 180 dias a partir da data de comunicação para retirada do meu produto, descrito na referida Ordem de Serviço, sem que tenha sido retirado, serei notificado através do e-mail e/ou WhatsApp informados na Ordem de Serviço, a fim de retirar meu produto no prazo de 10 dias. Caso o produto não seja retirado no prazo de 10 dias a contar da notificação, concordo com o perdimento do bem descrito na Ordem de Serviço acima nominada, em favor da {$text}, a fim de que realize o descarte apropriado do produto.</b>\n" . TbOs::SEPARADOR_OBS;
            $this->savePendentAssignature($tbOsControl);
        }

        DB::table('TB_OS')->insert($this->getTbOs());
        DB::table('TB_OS_NOME')->insert($this->getTbOsNome());
        DB::table('TB_OS_OBJETO_OS')->insert($this->getTbObjectOs());
        DB::table('TB_OS_BACKUP')->insert($this->getTbBackup());
        $this->createVisit();

        $items = $this->getItems();
        if (count($items) > 0) {
            foreach ($items as $item) {
                DB::table('TB_OS_ITEM')->insert($item);
            }
        }

        $this->handleNfeFile();

        DB::commit();

        $this->checkAndNotifyManagers();

        return ['ID_OS' => $this->id];
    }

    private function checkAndNotifyManagers()
    {

        $osHistory = VOs::where('ID_CLIENTE', $this->request->ID_CLIENTE)
            ->where('DT_OS', '>=', now()->subYear(1)->format('d.m.Y'))
            ->where('VLR_TOTAL', '<=', '150')
            ->orderBy('ID_OS', 'DESC')
            ->get();

        $osHistoryBySerial = collect();

        if ($this->request->filled('IDENT2') && !in_array(Str::lower($this->request->get('IDENT2')), ["n/a", "venda"])) {
            $osHistoryBySerial = VOs::where('IDENT2', trim(utf8_decode($this->request->IDENT2)))
                ->where('DT_OS', '>=', now()->subYear(5)->format('d.m.Y'))
                ->orderBy('ID_OS', 'DESC')
                ->get();
        }

        if ($osHistoryBySerial->isNotEmpty()) {

            $newArrHistory = [];
            foreach ($osHistory as $history) {
                $tmpHistory = json_decode($history);
                $tmpHistory->DT_OS = Utils::formatDate($tmpHistory->DT_OS);
                $tmpHistory->VLR_TOTAL = "R$ " . number_format($tmpHistory->VLR_TOTAL, 2, ',', '.');
                $newArrHistory[] = $tmpHistory;
            }

            $newOsHistoryBySerial = [];
            foreach ($osHistoryBySerial as $history) {
                $tmpHistory = json_decode($history);
                $tmpHistory->DT_OS = Utils::formatDate($tmpHistory->DT_OS);
                $tmpHistory->VLR_TOTAL = "R$ " . number_format($tmpHistory->VLR_TOTAL, 2, ',', '.');
                $newOsHistoryBySerial[] = $tmpHistory;
            }
            if (count($newArrHistory) > 0) {
                MailController::notificarGerenteNumeroOs($newArrHistory, $this->user->LOJA, $this->user->NOME, $this->cliente->NOME, $newOsHistoryBySerial);
            }
        } else if (!is_null($osHistory) && count($osHistory) > 1) {

            $newArrHistory = [];
            foreach ($osHistory as $history) {
                $tmpHistory = json_decode($history);
                $tmpHistory->DT_OS = Utils::formatDate($tmpHistory->DT_OS);
                $tmpHistory->VLR_TOTAL = "R$ " . number_format($tmpHistory->VLR_TOTAL, 2, ',', '.');
                $newArrHistory[] = $tmpHistory;
            }


            if (count($newArrHistory) > 0) {
                MailController::notificarGerenteNumeroOs($newArrHistory, $this->user->LOJA, $this->user->NOME, $this->cliente->NOME);
            }
        }
    }

    private function handleNfeFile()
    {
        if ($this->request->filled('NFE')) {
            $imageFile = new FileBase64();
            $imageFile->setBase64($this->request->NFE);
            $url = 'notas_fiscais/' . $this->user->ID_SHIP . '/' . $this->id . '/' . $imageFile->getName();
            $imageFile->save($url);

            DB::table('TB_OS_ASSINATURA')->insert([
                'ID_OS' => $this->id,
                'URL_NFE' => $url,
            ]);
        }
    }

    private function savePendentAssignature($tbOsControl)
    {
        // Salva a OS sem assinaturas;
        DB::table('TB_OS_CONTROL')
            ->where('ID_FUNCIONARIO', $this->user->ID_FUNCIONARIO)
            ->update(['EXTRA1' => $tbOsControl->EXTRA1 ? $tbOsControl->EXTRA1 . '|' . $this->id : $this->id]);
    }

    private function getTbOs()
    {
        return [
            'ID_OS' => $this->id,
            'ID_CLIENTE' => $this->request->ID_CLIENTE,
            'ID_VENDEDOR' => $this->user->ID_FUNCIONARIO,
            'DT_OS' => date('d.m.Y'),
            'HR_OS' => date('H:i:s'),
            'ID_PARCELA' => 1,
            'ID_STATUS' => 1,
            'OBSERVACAO' => utf8_decode($this->obs),
            'ID_TECNICO_RESP' => 0,
        ];
    }

    private function getTbObjectOs()
    {
        return [
            'ID_OS' => intval($this->id),
            'ID_OBJETO' => intval($this->request->ID_OBJETO),
            'DEFEITO' => trim(utf8_decode($this->request->DEFEITO)),
            'IDENT1' => trim(utf8_decode($this->request->IDENT1)),
            'IDENT2' => trim(utf8_decode($this->request->IDENT2)),
            'IDENT3' => trim(utf8_decode($this->request->IDENT3)),
            'IDENT4' => '',
        ];
    }

    private function getTbOsNome()
    {
        return [
            'ID_OS' =>  $this->id,
            'NOME' => trim(utf8_decode($this->cliente->NOME)),
            'CPF_CNPJ' => isset($this->document->CPF) ? $this->document->CPF : $this->document->CNPJ,
        ];
    }

    private function getItems()
    {
        $itemsOs = [];

        if (isset($this->request['ITEMS']) && count($this->request['ITEMS']) > 0) {
            foreach ($this->request['ITEMS'] as $value) {
                $itemsOs[] = [
                    'ID_ITEMOS' => "0",
                    'ID_OS' => $this->id,
                    'ID_IDENTIFICADOR' => $value['ID_IDENTIFICADOR'],
                    'ID_FUNCIONARIO' => $value['ID_FUNCIONARIO'],
                    'ITEM_CANCEL' => 'N',
                    'QTD_ITEM' => strval($value['QTD_ITEM']),
                    'VLR_UNIT' => doubleval($value['VLR_UNIT']),
                    'VLR_TOTAL' => doubleval($value['VLR_TOTAL']),
                    'VLR_DESC' => 0.0000,
                    'DT_LACTO' => date("d.m.Y"),
                    'CASAS_QTD' => 2,
                    'CASAS_VLR' => 2,
                    'ST' => 'T',
                    'DT_ITEM' => date("d.m.Y"),
                    'HR_ITEM' => date("H:i:s")
                ];
            }
        }

        return $itemsOs;
    }

    private function getTbBackup()
    {
        $backupData = $this->request->BACKUP;

        return [
            'ID_OS' => $this->id,
            'ID_FUNCIONARIO' => $this->user->ID_FUNCIONARIO,
            'BACKUP' => (!isset($backupData["DO_BACKUP"]) ? false : $backupData["DO_BACKUP"] === true) ? 1 : 0,
            'SATISFACAO' =>  $backupData["SATISFACAO"],
            'OBSERVACAO' => utf8_decode(trim($backupData["OBSERVACAO"])),
        ];
    }

    private function getDocument()
    {
        $documento = null;
        $documento = TbCliPf::where('ID_CLIENTE', $this->cliente->ID_CLIENTE)->first();


        if (empty($documento)) {
            $documento = TbCliPj::where('ID_CLIENTE', $this->cliente->ID_CLIENTE)->first();
        }


        if (empty($documento)) {
            throw new Exception("Documento CPF / CNPJ não cadastrado", Response::HTTP_NOT_FOUND);
        } else {
            $this->document = json_decode($documento);
        }
    }

    private function generateId()
    {
        $idOs = DB::select("SELECT GEN_ID(GEN_TB_DAV_ID, 1) FROM RDB\$DATABASE;");
        $this->id = $idOs[0]->GEN_ID;
    }

    private function validateOsCreatedBefore()
    {

        $docSearch = isset($this->document->CPF) ? $this->document->CPF : $this->document->CNPJ;

        $data = VOs::select('ID_OS', 'DT_OS', 'HR_OS', 'IDENT2')
            ->where('V_OS.CNPJ_CPF', $docSearch)
            ->orderBy('ID_OS', 'DESC')
            ->first();

        if (!is_null($data)) {
            $data = json_decode($data);
            $currentHourDate = Carbon::now();
            $date = Carbon::parse($data->DT_OS . " " . $data->HR_OS);

            $diff = $currentHourDate->diffInMinutes($date);

            if ($diff <= 3 && $data->IDENT2 == $this->request->IDENT2) {
                throw new Exception("Cliente já possuí uma OS que acabou de ser criada. " .
                    $data->ID_OS, Response::HTTP_BAD_REQUEST);
            }
        }
    }

    private function createVisit()
    {
        $ddd = "";
        $phone = "";

        if (!is_null($this->cliente->FONE_CELUL) && !is_null($this->cliente->DDD_CELUL)) {
            $ddd = $this->cliente->DDD_CELUL;
            $phone = $this->cliente->FONE_CELUL;
        } else if (!is_null($this->cliente->DDD_COMER) && !is_null($this->cliente->FONE_COMER) && !is_null($ddd) && !is_null($phone)) {
            $ddd = $this->cliente->DDD_COMER;
            $phone = $this->cliente->FONE_COMER;
        } else if (!is_null($this->cliente->FONE_RESID) && !is_null($this->cliente->DDD_RESID && !is_null($ddd) && !is_null($phone))) {
            $ddd = $this->cliente->FONE_RESID;
            $phone = $this->cliente->DDD_RESID;
        }

        $id_visitante = DB::select("SELECT GEN_ID(GEN_TB_VISITANTES_ID, 1) FROM RDB\$DATABASE;");
        $id_visitante = $id_visitante[0]->GEN_ID;

        DB::table('TB_VISITANTES')->insert([
            'ID_VISITANTES' => $id_visitante,
            'LOJA' => $this->user->LOJA,
            'NOME' => $this->cliente->NOME,
            'DDD_CELUL' => trim(preg_replace('/\D/', '', $ddd)),
            'FONE_CELUL' => $phone,
            'PROCURANDO_POR' => Str::limit($this->request->get('DEFEITO'), 70),
            'ID_OS' => $this->id,
            'CHEGOU_POR' => $this->request->get('CHEGOU_POR'),
            'DATA' => date('d.m.Y H:i:s'),
            'ATENDENTE' => $this->user->NOME,
        ]);
    }
}
