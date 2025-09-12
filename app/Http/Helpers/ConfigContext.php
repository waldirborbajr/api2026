<?php

namespace App\Http\Helpers;

use DateTime;
use Illuminate\Support\Facades\Crypt;

class ConfigContext
{
    const GERENTE = 'Gerente';
    const TECNICO = 'Técnico';
    const ATENDENTE = 'Atendente';
    const MARKETING = 'Marketing';
    const FINANCEIRO = 'Financeiro';

    const ID_SHIP_CURITIBA = "0000781354";
    const ID_SHIP_LONDRINA = "0000461951";
    const ID_SHIP_NATAL = "0001124470";
    const ID_SHIP_RECIFE = "0001281933";
    const ID_SHIP_ARACAJU = "0001388917";

    const DB_CURITIBA = "firebird";
    const DB_LONDRINA = "firebird_londrina";
    const DB_NATAL = "firebird_natal";
    const DB_RECIFE = "firebird_recife";
    const DB_ARACAJU = "firebird_aracaju";

    const STORE_CURITIBA = 'Omni Curitiba';
    const STORE_LONDRINA = 'Omni Londrina';
    const STORE_NATAL  = 'Omni Natal';
    const STORE_RECIFE = 'Omni Recife';
    const STORE_ARACAJU = 'Omni Aracaju';

    const institucionalCuritiba = "OMNI INFORMÁTICA LTDA - CNPJ: 81.655.441/0001-23 <br>
    Insc. Estadual: 101.972.58-51 <br>
    Avenida Cândido de Abreu, 526 Loja 7 - Centro Cívico - 80530-905 - Curitiba - PR <br>
    Fone: (41) 3888-7679 - Site: omniinformatica.com.br / Email: omni@omniinformatica.com.br <br>";

    const institucionalLondrina = "OMNI LONDRINA TECNOLOGIA LTDA ME - CNPJ: 20.174.797/0001-50<br />
    Insc. Estadual: 906.629.08-99 <br />
    Avenida Ayrton Senna da Silva, 500 - Loja 2 - Gleba Fazenda Palhano - 86050-460 - Londrina / PR <br />
    Fone: (43) 3027-7679 Site: www.omniinformatica.com.br / Email: omni@omniinformatica.com.br <br />";

    const institucionalNatal = "OMNI NATAL TECNOLOGIA LTDA ME - CNPJ: 25.306.048/0001-53<br />
    Insc. Estadual: 20.454.742-3 <br />
    Avenida Amintas Barros, 3700 – Loja 1B e 2B C.T.C  - Lagoa Nova - 59075-810 - Natal / RN  <br />
    Fone: (84) 3025-7679 - Site: www.omniinformatica.com.br / Email: omni@omniinformatica.com.br";

    const institucionalRecife = "OMNI RECIFE INFORMATICA LTDA - CNPJ: 32.980.174/0001-54<br />
    Insc. Estadual: 0818247-77 <br />
    Avenida Fernando Simões Barbosa, 266 - Loja 03 - Galeria - Boa Viagem - CEP 51020-390 - Recife / PE  <br />
    Fone: (81) 3877-7679 - Site: www.omniinformatica.com.br / Email: omni@omniinformatica.com.br";

    const institucionalAracaju = "OMNI ARACAJU TECNOLOGIA LTDA - CNPJ: 39.790.735/0001-00<br/>
    Insc. Estadual: 27.172.973-2 <br/>
    Avenida Hermes Fontes, 1695 Lojas 4 e 5  - Grageru - 49026-020 - Aracaju / SE  <br/>
    Fone: (079) 2106-7679 - Site: www.omniinformatica.com.br / Email: omni@omniinformatica.com.br";

    const GERENTES_IDS_CURITIBA = [53, 52, 54, 12, 119, 121];
    const GERENTES_IDS_LONDRINA = [1, 2, 4, 22, 23];
    const GERENTES_IDS_NATAL = [1, 2, 3, 23, 25];
    const GERENTES_IDS_RECIFE = [1, 2, 9, 10, 11];
    const GERENTES_IDS_ARACAJU = [1, 2, 6, 18, 18];

    const MARKETINGS_IDS_CURITIBA = [125, 147, 139];
    const MARKETINGS_IDS_LONDRINA = [27];
    const MARKETINGS_IDS_RECIFE = [22];
    const MARKETINGS_IDS_NATAL = [33];
    const MARKETINGS_IDS_ARACAJU = [15];

    const FINANCEIRO_IDS_CURITIBA = [122, 132, 150, 109];
    const FINANCEIRO_IDS_LONDRINA = [29, 33, 35, 38];
    const FINANCEIRO_IDS_RECIFE = [14, 18, 19, 20];
    const FINANCEIRO_IDS_NATAL = [28, 31, 34, 35];
    const FINANCEIRO_IDS_ARACAJU = [3, 7, 16, 17];

    const REABRIR_OS = [
        self::STORE_RECIFE => [24],
        self::STORE_LONDRINA => [27],
        self::STORE_NATAL => [33],
        self::STORE_ARACAJU => [15],
        self::STORE_CURITIBA => [125],
    ];

    static function canRabrirOs($user_id, $loja)
    {
        if (self::REABRIR_OS[$loja]) {
            return in_array($user_id, self::REABRIR_OS[$loja]);
        }

        return false;
    }

    static public function curitiba($user)
    {
        $cidade = 'Curitiba';
        $cargo = self::cargoCuritba($user->CARGO, $user->ID_FUNCIONARIO);
        return [
            'ID_FUNCIONARIO' => $user->ID_FUNCIONARIO,
            'PRIMEIRO_NOME' => explode(" ", $user->NOME)[0],
            'NOME' => $user->NOME,
            'CARGO' => $cargo,
            'LOJA' => self::STORE_CURITIBA,
            'CIDADE' => $cidade,
            'ID_SHIP' => self::ID_SHIP_CURITIBA,
            'INSTITUCIONAL' => self::institucionalCuritiba,
            'TOKEN' => self::makeToken($user->ID_FUNCIONARIO, self::ID_SHIP_CURITIBA),
            'REABRIR_OS' => $cargo === self::GERENTE || self::canRabrirOs($user->ID_FUNCIONARIO, self::STORE_CURITIBA),
        ];
    }
    static public function londrina($user)
    {
        $cidade = 'Londrina';
        $cargo = self::cargoLondrina($user->CARGO, $user->ID_FUNCIONARIO);
        $loja = 'Omni ' . $cidade;
        return [
            'ID_FUNCIONARIO' => $user->ID_FUNCIONARIO,
            'PRIMEIRO_NOME' => explode(" ", $user->NOME)[0],
            'NOME' => $user->NOME,
            'CARGO' => $cargo,
            'LOJA' => $loja,
            'CIDADE' => $cidade,
            'ID_SHIP' => self::ID_SHIP_LONDRINA,
            'INSTITUCIONAL' => self::institucionalLondrina,
            'TOKEN' => self::makeToken($user->ID_FUNCIONARIO, self::ID_SHIP_LONDRINA),
            'REABRIR_OS' => $cargo === self::GERENTE || self::canRabrirOs($user->ID_FUNCIONARIO, self::STORE_LONDRINA)
        ];
    }
    static public function natal($user)
    {
        $cidade = 'Natal';

        $cargo = self::cargoNatal($user->CARGO, $user->ID_FUNCIONARIO);
        return [
            'ID_FUNCIONARIO' => $user->ID_FUNCIONARIO,
            'PRIMEIRO_NOME' => explode(" ", $user->NOME)[0],
            'NOME' => $user->NOME,
            'CARGO' => $cargo,
            'LOJA' => self::STORE_NATAL,
            'CIDADE' => $cidade,
            'ID_SHIP' => self::ID_SHIP_NATAL,
            'INSTITUCIONAL' => self::institucionalNatal,
            'TOKEN' => self::makeToken($user->ID_FUNCIONARIO, self::ID_SHIP_NATAL),
            'REABRIR_OS' => $cargo === self::GERENTE || self::canRabrirOs($user->ID_FUNCIONARIO, self::STORE_NATAL)
        ];
    }

    static public function recife($user)
    {
        $cidade = 'Recife';
        $cargo = self::cargoRecife($user->CARGO, $user->ID_FUNCIONARIO);
        return [
            'ID_FUNCIONARIO' => $user->ID_FUNCIONARIO,
            'PRIMEIRO_NOME' => explode(" ", $user->NOME)[0],
            'NOME' => $user->NOME,
            'CARGO' => $cargo,
            'LOJA' => self::STORE_RECIFE,
            'CIDADE' => $cidade,
            'ID_SHIP' => self::ID_SHIP_RECIFE,
            'INSTITUCIONAL' => self::institucionalRecife,
            'TOKEN' => self::makeToken($user->ID_FUNCIONARIO, self::ID_SHIP_RECIFE),
            'REABRIR_OS' => $cargo === self::GERENTE || self::canRabrirOs($user->ID_FUNCIONARIO, self::STORE_RECIFE)
        ];
    }

    static public function aracaju($user)
    {
        $cidade = 'Aracaju';
        $cargo = self::cargoAracaju($user->CARGO, $user->ID_FUNCIONARIO);
        return [
            'ID_FUNCIONARIO' => $user->ID_FUNCIONARIO,
            'PRIMEIRO_NOME' => explode(" ", $user->NOME)[0],
            'NOME' => $user->NOME,
            'CARGO' => $cargo,
            'LOJA' => self::STORE_ARACAJU,
            'CIDADE' => $cidade,
            'ID_SHIP' => self::ID_SHIP_ARACAJU,
            'INSTITUCIONAL' => self::institucionalAracaju,
            'TOKEN' => self::makeToken($user->ID_FUNCIONARIO, self::ID_SHIP_ARACAJU),
            'REABRIR_OS' => $cargo === self::GERENTE || self::canRabrirOs($user->ID_FUNCIONARIO, self::STORE_ARACAJU)
        ];
    }


    static public function cargoCuritba($cargo, $id)
    {
        if (in_array($id, self::GERENTES_IDS_CURITIBA)) {
            return self::GERENTE;
        } else if (in_array($id, self::MARKETINGS_IDS_CURITIBA)) {
            return self::MARKETING;
        } else if (in_array($id, self::FINANCEIRO_IDS_CURITIBA)) {
            return self::FINANCEIRO;
        } else if ($cargo != null && $cargo == "Técnico Apple") {
            return self::TECNICO;
        } else {
            return self::ATENDENTE;
        }
    }

    static public function cargoLondrina($cargo, $id)
    {
        if (in_array($id, self::GERENTES_IDS_LONDRINA)) {
            return self::GERENTE;
        } else if (in_array($id, self::MARKETINGS_IDS_LONDRINA)) {
            return self::MARKETING;
        } else if (in_array($id, self::FINANCEIRO_IDS_LONDRINA)) {
            return self::FINANCEIRO;
        } else if ($cargo != null && $cargo == "Técnico Apple") {
            return self::TECNICO;
        } else {
            return self::ATENDENTE;
        }
    }

    static public function cargoNatal($cargo, $id)
    {
        if (in_array($id, self::GERENTES_IDS_NATAL)) {
            return self::GERENTE;
        } else if (in_array($id, self::MARKETINGS_IDS_NATAL)) {
            return self::MARKETING;
        } else if (in_array($id, self::FINANCEIRO_IDS_NATAL)) {
            return self::FINANCEIRO;
        } else if ($cargo != null && $cargo == "Técnico Apple") {
            return self::TECNICO;
        } else {
            return self::ATENDENTE;
        }
    }

    static public function cargoRecife($cargo, $id)
    {
        if (in_array($id, self::GERENTES_IDS_RECIFE)) {
            return self::GERENTE;
        } else if (in_array($id, self::MARKETINGS_IDS_RECIFE)) {
            return self::MARKETING;
        } else if (in_array($id, self::FINANCEIRO_IDS_RECIFE)) {
            return self::FINANCEIRO;
        } else if ($cargo != null && $cargo == "Técnico Apple") {
            return self::TECNICO;
        } else {
            return self::ATENDENTE;
        }
    }

    static public function cargoAracaju($cargo, $id)
    {
        if (in_array($id, self::GERENTES_IDS_ARACAJU)) {
            return self::GERENTE;
        } else if (in_array($id, self::MARKETINGS_IDS_ARACAJU)) {
            return self::MARKETING;
        } else if (in_array($id, self::FINANCEIRO_IDS_ARACAJU)) {
            return self::FINANCEIRO;
        } else if ($cargo != null && $cargo == "Técnico Apple") {
            return self::TECNICO;
        } else {
            return self::ATENDENTE;
        }
    }

    static public function getDatabaseByIp($ip)
    {

        $database = null;

        switch ($ip) {
            case '192.168.3':
                $database = self::DB_RECIFE;
                break;
            case '192.168.1':
                $database = self::DB_LONDRINA;
                break;
            case '192.168.2':
                $database = self::DB_NATAL;
                break;
            case '192.168.4':
                $database = self::DB_ARACAJU;
                break;
            default:
                $database = self::DB_CURITIBA;
        }

        return $database;
    }

    static public function getDatabaseByShipTo($id_ship)
    {

        $database = null;

        switch ($id_ship) {
            case $id_ship == self::ID_SHIP_CURITIBA:
                $database = self::DB_CURITIBA;
                break;
            case $id_ship == self::ID_SHIP_LONDRINA:
                $database = self::DB_LONDRINA;
                break;
            case $id_ship == self::ID_SHIP_NATAL:
                $database = self::DB_NATAL;
                break;
            case $id_ship == self::ID_SHIP_RECIFE:
                $database = self::DB_RECIFE;
                break;
            case $id_ship == self::ID_SHIP_ARACAJU:
                $database = self::DB_ARACAJU;
                break;
        }

        return $database;
    }

    static public function getInstitucionalByShipTo($id_ship)
    {

        $instiucional = null;

        switch ($id_ship) {
            case $id_ship == self::ID_SHIP_CURITIBA:
                $instiucional = self::institucionalCuritiba;
                break;
            case $id_ship == self::ID_SHIP_LONDRINA:
                $instiucional = self::institucionalLondrina;
                break;
            case $id_ship == self::ID_SHIP_NATAL:
                $instiucional = self::institucionalNatal;
                break;
            case $id_ship == self::ID_SHIP_RECIFE:
                $instiucional = self::institucionalRecife;
                break;
            case $id_ship == self::ID_SHIP_ARACAJU:
                $instiucional = self::institucionalAracaju;
                break;
        }

        return $instiucional;
    }

    static public function getCompanyByShipTo($id_ship)
    {
        switch ($id_ship) {
            case $id_ship == self::ID_SHIP_CURITIBA:
                return 'OMNI INFORMÁTICA LTDA, CNPJ: 81.655.441/0001-23';
            case $id_ship == self::ID_SHIP_LONDRINA:
                return 'OMNI LONDRINA TECNOLOGIA LTDA ME, CNPJ: 20.174.797/0001-50';
            case $id_ship == self::ID_SHIP_NATAL:
                return 'OMNI NATAL TECNOLOGIA LTDA ME, CNPJ: 25.306.048/0001-53';
            case $id_ship == self::ID_SHIP_RECIFE:
                return 'OMNI RECIFE INFORMATICA LTDA, CNPJ: 32.980.174/0001-54';
            case $id_ship == self::ID_SHIP_ARACAJU:
                return 'OMNI ARACAJU TECNOLOGIA LTDA, CNPJ: 39.790.735/0001-00';
        }
    }

    static public function getStoreByIp($ip)
    {

        $store = null;

        switch ($ip) {
            case '192.168.3':
                $store = self::STORE_RECIFE;
                break;
            case '192.168.1':
                $store = self::STORE_LONDRINA;
                break;
            case '192.168.2':
                $store = self::STORE_NATAL;
                break;
            case '192.168.4':
                $store = self::STORE_ARACAJU;
                break;
            default:
                $store = self::STORE_CURITIBA;
        }

        return $store;
    }

    static public function getStoreByIdShip($ship)
    {
        $store = null;

        switch ($ship) {
            case self::ID_SHIP_RECIFE:
                $store = self::STORE_RECIFE;
                break;
            case self::ID_SHIP_LONDRINA:
                $store = self::STORE_LONDRINA;
                break;
            case self::ID_SHIP_NATAL:
                $store = self::STORE_NATAL;
                break;
            case self::ID_SHIP_ARACAJU:
                $store = self::STORE_ARACAJU;
                break;
            default:
                $store = self::STORE_CURITIBA;
        }

        return $store;
    }

    static public function getCargo($ship, $cargo, $idFuncionario)
    {
        $cargoUsuario = null;

        switch ($ship) {
            case self::ID_SHIP_RECIFE:
                $cargoUsuario = self::cargoRecife($cargo, $idFuncionario);
                break;
            case self::ID_SHIP_LONDRINA:
                $cargoUsuario = self::cargoLondrina($cargo, $idFuncionario);
                break;
            case self::ID_SHIP_NATAL:
                $cargoUsuario = self::cargoNatal($cargo, $idFuncionario);
                break;
            case self::ID_SHIP_ARACAJU:
                $cargoUsuario = self::cargoAracaju($cargo, $idFuncionario);
                break;
            default:
                $cargoUsuario = self::cargoCuritba($cargo, $idFuncionario);
        }

        return $cargoUsuario;
    }

    public static function makeToken($funcionario, $id_ship)
    {

        $data = [
            'DATE' => (new DateTime("now")),
            'ID_FUNCIONARIO' => $funcionario,
            'ID_SHIP' => $id_ship
        ];

        return Crypt::encrypt($data);
    }

    public static function undoToken($token)
    {
        return Crypt::decrypt($token);
    }
}
