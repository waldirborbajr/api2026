<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\OrdemDeServicoController;
use App\Http\Controllers\Controller;

use App\Http\Helpers\ConfigContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PublicController extends Controller
{
    public function showOsQrCode($hash)
    {

        $dataHash = Crypt::decrypt($hash);

        $os = $dataHash['OS'];
        $id_ship = $dataHash['ID_SHIP'];

        DB::setDefaultConnection(ConfigContext::getDatabaseByShipTo($id_ship));

        $data = OrdemDeServicoController::getDataOsPublic($os);

        if (count($data) == 0) {
            return view('404');
        }

        return view('ordem_de_servico_public', $data);
    }
}
