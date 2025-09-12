<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

trait Connection
{
    public function __construct()
    {
        parent::__construct();

        $data_session = Session::get('DATABASE');

        // if ($data_session == null || $data_session == "") {
        //     $IP = \Request::ip();
        //     $split_ip = substr($IP, 0, 9);
        //     switch ($split_ip) {
        //         case '192.168.1':
        //             DB::setDefaultConnection('firebird_londrina');
        //             break;

        //         case '192.168.2':
        //             DB::setDefaultConnection('firebird_natal');
        //             break;

        //         case '192.168.3':
        //             DB::setDefaultConnection('firebird_recife');
        //             break;

        //         default:
        //             DB::setDefaultConnection('firebird');
        //             break;
        //     }
        // } else {
        //     DB::setDefaultConnection($data_session);
        // }
    }
}
