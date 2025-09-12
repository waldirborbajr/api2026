<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Traits\Charset;

class VFuncionarios extends Model
{
   use Charset;

    protected $table = "V_FUNCIONARIOS";

    protected $primaryKey = 'ID_FUNCIONARIO';

    protected $guarded = ['ID_FUNCIONARIO'];

    protected $fillable = [
        'APELIDO',
        'CARGO',
        'CELULAR',
        'CIDADE',
        'CPF',
        'DATA_ADMIS',
        'DATA_DEMIS',
        'DATA_NASCT',
        'DDD',
        'EMAIL',
        'END_BAIRRO',
        'END_CEP',
        'END_COMPLE',
        'END_LOGRAD',
        'END_NUMERO',
        'END_TIPO',
        'EXTRA',
        'FONE',
        'ID_FUNCIONARIO',
        'IP',
        'LOGIN_CENTRAL',
        'NOME',
        'N_REGISTRO',
        'OBSERVACAO',
        'PIS',
        'RAMAL',
        'RG',
        'SALARIO',
        'SETOR',
        'STATUS',
        'U',
    ];


    public $hidden = ['SENHA'];
    public $timestamps = false;

    public function getAuthPassword()
    {
        return $this->SENHA;
    }

    public function scopeAtivos($query)
    {
        return $query->where('STATUS', 'A')->orderBy('NOME', 'ASC')->get();
    }
}
