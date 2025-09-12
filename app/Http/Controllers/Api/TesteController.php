<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TesteController extends Controller
{
    //
    public function teste(Request $request){
        dd($request);
        return OnResponse::success("PING");
    }
}
