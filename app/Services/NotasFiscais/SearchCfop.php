<?php

namespace App\Services\NotasFiscais;

use App\Models\TbCfopSis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchCfop
{
    private $request;
    private $user;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->user = Auth::guard('api')->user();
    }

    public function get()
    {
        $data = TbCfopSis::all();

        return $data;
    }
}
