<?php

namespace App\Http\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class Utils
{
    static function validarDocumento($doc)
    {
        if (strlen($doc) == 14) {

            $cpf = preg_replace('/[^0-9]/', '', (string) $doc);

            if (strlen($cpf) != 11) {

                return false;
            }

            // Verifica se foi informada uma sequência de digitos repetidos. Ex: 111.111.111-11
            if (preg_match('/(\d)\1{10}/', $cpf)) {
                return false;
            }

            // Faz o calculo para validar o CPF
            for ($t = 9; $t < 11; $t++) {
                for ($d = 0, $c = 0; $c < $t; $c++) {
                    $d += $cpf{
                        $c} * (($t + 1) - $c);
                }
                $d = ((10 * $d) % 11) % 10;
                if ($cpf{
                    $c} != $d) {
                    return false;
                }
            }

            return true;
        } else if (strlen($doc) == 18) {
            $cnpj = preg_replace('/[^0-9]/', '', (string) $doc);
            // Valida tamanho
            if (strlen($cnpj) != 14)
                return false;
            // Valida primeiro dígito verificador
            for ($i = 0, $j = 5, $soma = 0; $i < 12; $i++) {
                $soma += $cnpj{
                    $i} * $j;
                $j = ($j == 2) ? 9 : $j - 1;
            }
            $resto = $soma % 11;
            if ($cnpj{
                12} != ($resto < 2 ? 0 : 11 - $resto))
                return false;
            // Valida segundo dígito verificador
            for ($i = 0, $j = 6, $soma = 0; $i < 13; $i++) {
                $soma += $cnpj{
                    $i} * $j;
                $j = ($j == 2) ? 9 : $j - 1;
            }
            $resto = $soma % 11;

            return $cnpj{
                13} == ($resto < 2 ? 0 : 11 - $resto);
        }
    }

    static function formatarCnpj($cnpj)
    {
        return preg_replace("/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/", "\$1.\$2.\$3/\$4-\$5", $cnpj);
    }

    static function formatarCpf($cpf)
    {
        return preg_replace("/(\d{3})(\d{3})(\d{3})(\d{2})/", "\$1.\$2.\$3-\$4", $cpf);
    }


    static function getDatabase()
    {
        $data_session = Session::get('DATABASE');
        $database = null;
        if ($data_session == null || $data_session == "") {
            $IP = \Request::ip();
            $split_ip = substr($IP, 0, 9);
            switch ($split_ip) {
                case '192.168.1':
                    DB::setDefaultConnection('firebird_londrina');
                    break;

                case '192.168.2':
                    DB::setDefaultConnection('firebird_natal');
                    break;

                case '192.168.3':
                    DB::setDefaultConnection('firebird_recife');
                    break;

                default:
                    DB::setDefaultConnection('firebird');
                    break;
            }
        } else {

            DB::setDefaultConnection($data_session);
        }

        return $data_session;
    }

    static function formatDate($data)
    {
        return Carbon::parse($data)->format('d/m/Y');
    }

    static function formatFromStringDate($data)
    {
        return implode("/", array_reverse(explode("-", $data)));
    }
}
