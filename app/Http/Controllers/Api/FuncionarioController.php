<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VFuncionarios;
use Illuminate\Http\Request;

class FuncionarioController extends Controller
{
    //
    public function index(){
        $funcionarios = VFuncionarios::get();
    }
}
