<?php

namespace App\Services\Visitantes;

use App\Http\Helpers\ConfigContext;
use App\Models\TbVisitante;
use Illuminate\Support\Facades\Auth;

class FetchVisits
{
  private $request;
  private $user;
  private $query;


  public function __construct()
  {
    $this->request = request();
    $this->user = Auth::guard('api')->user();
    $this->query = TbVisitante::query();
  }

  public function get()
  {
    if ($this->request->filled('data')) {
      $this->query = $this->query->where('DATA', 'LIKE', '' .  $this->request->get('data') . '%');
      //$this->query = $this->query->where('DATA', $this->request->get('data'));
    }


    if ($this->user->CARGO == ConfigContext::GERENTE) {
      if ($this->request->filled('atendente')) {
        $this->query = $this->query->where('ATENDENTE', $this->request->get('atendente'));
      }
    } else {
      $this->query = $this->query->where('ATENDENTE', $this->user->NOME);
    }


    $this->query = $this->query->where('LOJA', $this->user->LOJA);

    return $this->query->paginate();
  }
}
