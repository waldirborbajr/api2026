<?php

namespace App\Services\EstoqueProduto;

use App\EstoqueProduto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreEstoqueProdutos
{
   private $request;

   public function __construct()
   {
      $this->request = request();
   }

   public function handle()
   {
      $data = $this->request->all();

      $user = Auth::guard('api')->user();
      $data['criado_por'] = $user->NOME;
      $data['atualizado_por'] = $user->NOME;
      $data['loja'] = $user->LOJA;

      $produto = EstoqueProduto::create($data);
      return $produto;
   }
}
