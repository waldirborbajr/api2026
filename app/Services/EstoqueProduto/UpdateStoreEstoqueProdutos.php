<?php

namespace App\Services\EstoqueProduto;

use App\EstoqueProduto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpdateStoreEstoqueProdutos
{
   private Request $request;
   private int $id;

   public function __construct(int $id)
   {
      $this->request = request();
      $this->id = $id;
   }

   public function handle()
   {
      $product = EstoqueProduto::find($this->id);

      throw_if(is_null($product), new \Exception("Produto não encontrado", 404));

      $data = $this->request->all();

      unset($data['criado_por']);
      $user = Auth::guard('api')->user();
      $data['atualizado_por'] = $user->NOME;

      $product->update($data);

      return $product;
   }
}
