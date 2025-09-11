<?php

namespace App\Providers;

use App\Http\Helpers\ConfigContext;
use App\Models\TbOsControl;
use App\Models\VFuncionarios;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Auth::viaRequest('token', function ($request) {
            $token = $request->header("Authorization");
            if (!is_null($token)) {
                $dataToken = ConfigContext::undoToken($token);
                $database = ConfigContext::getDatabaseByShipTo($dataToken['ID_SHIP']);
                DB::setDefaultConnection($database);
                $user = VFuncionarios::find($dataToken['ID_FUNCIONARIO']);
                $user = json_decode($user);
                $user->ID_SHIP = $dataToken['ID_SHIP'];
                $user->PRIMEIRO_NOME = explode(" ", $user->NOME)[0];
                $user->LOJA = ConfigContext::getStoreByIdShip($dataToken['ID_SHIP']);
                $user->CARGO = ConfigContext::getCargo($dataToken['ID_SHIP'], $user->CARGO, $user->ID_FUNCIONARIO);
                $user->CAN_REABRIR_OS = ConfigContext::canRabrirOs($user->ID_FUNCIONARIO, $user->LOJA);
                return $user;
            }
        });
    }
}
