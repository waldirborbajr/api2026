<?php

namespace App\Http\Middleware;

use App\Http\Helpers\ConfigContext;
use App\Http\Helpers\OnResponse;
use Closure;
use DateTime;
use Illuminate\Support\Facades\DB;

use function GuzzleHttp\json_decode;

class ConnectionDatabase
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */

    public function handle($request, Closure $next)
    {
        $token = $request->header("Authorization");

        if (isset($token)) {

            if (!empty($token) && !htmlspecialchars(base64_decode($token))) {
                return OnResponse::bad('Token inválido. Efetue o login para acessar esse recurso ');
            }

            $dataToken = ConfigContext::undoToken($token);

            $id_ship = $dataToken['ID_SHIP'];

            $currentDate = new DateTime("today");
            $currentDate = $currentDate->format('d/m/Y');

            $dateToken = new DateTime($dataToken['DATE']->date);
            $dateToken = $dateToken->format('d/m/Y');

            if ($dateToken != $currentDate) {
                return OnResponse::bad('Necessário efetuar login para validar um novo token.');
            }

            if (!isset($id_ship) && !empty($id_ship)) {
                return OnResponse::bad('Necessário efetuar autenticação para acessar esse recurso.');
            }

            $database = ConfigContext::getDatabaseByShipTo($id_ship);


            if ($database == null) {
                return OnResponse::bad('Necessário efetuar autenticação para acessar esse recurso, pois o Token é inválido');
            }

            DB::setDefaultConnection($database);

            return $next($request);
        } else {
            return OnResponse::bad('Necessário efetuar autenticação para acessar esse recurso.');
        }
    }
}
