<?php

namespace App\Services\EstoqueProduto;

use App\EstoqueProduto;
use Illuminate\Support\Facades\Auth;

class ShowEstoqueProdutos
{
   private $currentStore;
   private $request;
   private $id;

   public function __construct($id)
   {
      $this->id = $id;
      $this->currentStore = Auth::guard('api')->user()->LOJA;
      $this->request = request();
   }

   public function handle()
   {
      $product = EstoqueProduto::find($this->id);
      return $product;
   }
}
