<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Helpers\ConfigContext;
use App\Http\Helpers\OnResponse;
use App\Http\Requests\LoginRequest;
use App\Models\VFuncionarios;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
 public function index(LoginRequest $request)
    {
        try {

            // return OnResponse::success(VFuncionarios::all());
            // dd(VFuncionarios::select('NOME', 'CARGO')->orderBy('NOME', 'DESC')->get());

            // Pega o IP do usuário para definir qual loja o usuario pertence;
            $ip = $request->ip();
            $ip = substr($ip, 0, 9);

             dd($ip);
             Debugbar::info($ip);

            $database = ConfigContext::getDatabaseByIp($ip);
            DB::setDefaultConnection($database);

            $login = strtoupper(md5(strtoupper(($request->get('login') . $request->get('password')))));

            $user = VFuncionarios::where('SENHA', $login)->where('NOME', $request->get('login'))->where('STATUS', 'A')->first();


            if (empty($user)) {
                return OnResponse::bad('Login incorreto ou não encontrado. Tente novamente');
            }

            $dataUser = null;

            switch ($ip) {
                case '192.168.1':
                    $dataUser = ConfigContext::londrina(json_decode($user));
                    break;
                case '192.168.2':
                    $dataUser = ConfigContext::natal(json_decode($user));
                    break;
                case '192.168.3':
                    $dataUser = ConfigContext::recife(json_decode($user));
                    break;
                case '192.168.4':
                    $dataUser = ConfigContext::aracaju(json_decode($user));
                    break;
                default:
                    $dataUser = ConfigContext::curitiba(json_decode($user));
                    break;
            }

            return OnResponse::success(['user' =>  $dataUser]);
        } catch (Exception $e) {
            return OnResponse::error($e->getMessage(), 'Houve um erro inesperado. Tente novamente mais tarde.');
        }
    }

    public function opcoesLoja()
    {

        $dataLondrina = [
            'ID_SHIP' => ConfigContext::ID_SHIP_LONDRINA,
            'INSTITUCIONAL' => ConfigContext::institucionalLondrina,
            'LOJA' => ConfigContext::STORE_LONDRINA
        ];

        $dataNatal = [
            'ID_SHIP' => ConfigContext::ID_SHIP_NATAL,
            'INSTITUCIONAL' => ConfigContext::institucionalNatal,
            'LOJA' => ConfigContext::STORE_NATAL
        ];


        $dataRecife = [
            'ID_SHIP' => ConfigContext::ID_SHIP_RECIFE,
            'INSTITUCIONAL' => ConfigContext::institucionalRecife,
            'LOJA' => ConfigContext::STORE_RECIFE
        ];

        $dataCuritiba = [
            'ID_SHIP' => ConfigContext::ID_SHIP_CURITIBA,
            'INSTITUCIONAL' => ConfigContext::institucionalCuritiba,
            'LOJA' => ConfigContext::STORE_CURITIBA
        ];

        $dataAracaju = [
            'ID_SHIP' => ConfigContext::ID_SHIP_ARACAJU,
            'INSTITUCIONAL' => ConfigContext::institucionalAracaju,
            'LOJA' => ConfigContext::STORE_ARACAJU
        ];

        return OnResponse::success([$dataCuritiba, $dataLondrina, $dataNatal, $dataRecife, $dataAracaju]);
    }

    public function refreshNovoTokenLojaSelecionada($idFuncionario, $idShip)
    {


        $dataUser = null;

        $user = (object) Auth::guard('api')->user();

        $database = ConfigContext::getDatabaseByShipTo($idShip);
        DB::setDefaultConnection($database);

        $userFuncionario = VFuncionarios::where('NOME', $user->NOME)->first();

        if (is_null($userFuncionario)) {
            return OnResponse::not_found('Usuário não encontrado na loja de ' .  ConfigContext::getStoreByIdShip($idShip));
        }

        $userFuncionario = json_decode($userFuncionario);

        switch ($idShip) {
            case ConfigContext::ID_SHIP_LONDRINA:
                $dataUser = ConfigContext::londrina($userFuncionario);
                break;
            case ConfigContext::ID_SHIP_NATAL:
                $dataUser = ConfigContext::natal($userFuncionario);
                break;
            case ConfigContext::ID_SHIP_RECIFE:
                $dataUser = ConfigContext::recife($userFuncionario);
                break;
            case ConfigContext::ID_SHIP_ARACAJU:
                $dataUser = ConfigContext::aracaju($userFuncionario);
                break;
            default:
                $dataUser = ConfigContext::curitiba($userFuncionario);
                break;
        }

        return OnResponse::success(['user' => $dataUser]);
    }

    public function info(Request $request)
    {

        $ip = $request->ip();
        $ip = substr($ip, 0, 9);

        $data = null;

        switch ($ip) {
            case '192.168.0':
                $data = [
                    'loja' => ConfigContext::STORE_CURITIBA,
                    'IP' => $ip,
                ];
                break;
            case '192.168.1':
                $data = [
                    'loja' => ConfigContext::STORE_LONDRINA,
                    'IP' => $ip,
                ];
                break;
            case '192.168.2':
                $data = [
                    'loja' => ConfigContext::STORE_NATAL,
                    'IP' => $ip,
                ];
                break;
            case '192.168.3':
                $data = [
                    'loja' => ConfigContext::STORE_RECIFE,
                    'IP' => $ip,
                ];
                break;
            case '192.168.4':
                $data = [
                    'loja' => ConfigContext::STORE_ARACAJU,
                    'IP' => $ip,
                ];
                break;
            default:
                $data = [
                    'loja' => 'Ambiente de desenvolvimento',
                    'IP' => $ip,
                ];
                break;
        }

        return OnResponse::success($data);
    }
}
