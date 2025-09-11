<?php

namespace App\Services\Visitantes;

use App\Models\TbCfopSis;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreVisit
{
  private $request;
  private $user;

  const ORIGIN_OPTIONS = [
    'JA É CLIENTE',
    'INSTAGRAM',
    'GOOGLE',
    'FACEBOOK',
    'APPLE 0800',
    'E-MAIL MARKETING',
    'INDICACAO',
    'OUTRO',
  ];

  public function __construct()
  {
    $this->request = request();
    $this->user = Auth::guard('api')->user();
    $this->handle();
  }

  private function handle()
  {

    throw_if(is_null($this->request->get('NOME')), new \Exception('O campo nome é obrigatório', Response::HTTP_BAD_REQUEST));
    throw_if(is_null($this->request->get('PROCURANDO_POR')), new \Exception('O campo procurando por é obrigatório', Response::HTTP_BAD_REQUEST));
    throw_if(is_null($this->request->get('CHEGOU_POR')), new \Exception('O campo chegou por é obrigatório', Response::HTTP_BAD_REQUEST));

    $phone = null;

    if (!is_null($this->request->get('TELEFONE'))) {
      $phone = $this->request->get('TELEFONE');
      $phone = explode(" ", $phone);
      throw_if(count($phone) != 2, new \Exception('Campo telefone inválido', Response::HTTP_BAD_REQUEST));
    }

    $id_visitante = DB::select("SELECT GEN_ID(GEN_TB_VISITANTES_ID, 1) FROM RDB\$DATABASE;");
    $id_visitante = $id_visitante[0]->GEN_ID;

    DB::table('TB_VISITANTES')->insert([
      'ID_VISITANTES' => $id_visitante,
      'LOJA' => $this->user->LOJA,
      'NOME' => $this->request->get('NOME'),
      'DDD_CELUL' => preg_replace('/\D/', '', $phone[0]),
      'FONE_CELUL' => $phone[1],
      'PROCURANDO_POR' => Str::limit($this->request->get('PROCURANDO_POR'), 70),
      'ID_OS' => $this->request->get('ID_OS'),
      'CHEGOU_POR' => $this->request->get('CHEGOU_POR'),
      'DATA' => date('d.m.Y H:i:s'),
      'ATENDENTE' => $this->user->NOME,
    ]);

    DB::commit();
  }
}
