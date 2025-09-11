<?php

namespace App\Services\EstoqueProduto;

use App\EstoqueProduto;
use App\Http\Helpers\ConfigContext;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FetchEstoqueProdutos
{
   private $currentStore;
   private $request;

   private $stores = [
      ConfigContext::STORE_CURITIBA,
      ConfigContext::STORE_LONDRINA,
      ConfigContext::STORE_NATAL,
      ConfigContext::STORE_RECIFE,
      ConfigContext::STORE_ARACAJU,
   ];

   public function __construct()
   {
      $this->currentStore = Auth::guard('api')->user()->LOJA;
      $this->request = request();
   }

   public function handle()
   {
      $products = EstoqueProduto::where('tipo', $this->request->get('tipo'))->orderBy('id', 'DESC')->get();

      $response = [];

      $response[Str::snake($this->currentStore)] = [
         'products' => $products->filter(function ($item) {
            return $item->loja == $this->currentStore;
         })->values()
            ->map(function ($item) {
               $item->valor_formatado = number_format($item->valor, 2, ',', '.');
               return $item;
            })->values()
      ];

      foreach ($this->stores as $store) {
         if ($this->currentStore != $store) {
            $response[Str::snake($store)] = [
               'products' => $products->filter(function ($item) use ($store) {
                  return $item->loja == $store;
               })->values()->map(function ($item) {
                  $item->valor_formatado = number_format($item->valor, 2, ',', '.');
                  return $item;
               })->values(),
            ];
         }
      }

      return $response;
   }
}
