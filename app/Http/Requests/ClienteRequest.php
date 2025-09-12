<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {

        return [
            'NOME' => 'required|max:60',
            'DOCUMENTO' => 'required|min:14|max:18',
            'EMAIL_CONT' => 'required|max:70',
            'END_CEP' => 'max:9',
            'END_NUMERO' => 'max:5',
            'END_LOGRAD' => 'max:40',
            'END_BAIRRO' => 'max:35',
            'END_BAIRRO' => 'max:35',
            'END_COMPLE' => 'max:30',
            'CONTATO' => 'max:35',
            'DDD_CELUL' => 'max:2',
            'FONE_CELUL' => 'max:13',
            'DDD_COMER' => 'max:2',
            'FONE_COMER' => 'max:13',
            'DDD_RESID' => 'max:2',
            'FONE_RESID' => 'max:13',
        ];
    }

    public function messages()
    {
        return [
            'NOME.required' => 'Informe o nome.',
            'NOME.max' => 'O campo NOME atinge o utrapassou o máximo de caracteres.',
            'DOCUMENTO.required' => 'Informe o documento.',
            'DOCUMENTO.min' => 'Documento deve ser informado com pontuação',
            'DOCUMENTO.max' => 'Documento deve ser informado com pontuação',
            'EMAIL_CONT.required' => 'Informe um e-mail de contato.',
            'END_CEP' => 'O campo END_CEP atinge o utrapassou o máximo de caracteres.',
            'END_NUMERO' => 'O campo END_NUMERO atinge o utrapassou o máximo de caracteres.',
            'END_LOGRAD' => 'O campo END_LOGRAD atinge o utrapassou o máximo de caracteres.',
            'END_BAIRRO' => 'O campo END_BAIRRO atinge o utrapassou o máximo de caracteres.',
            'END_BAIRRO' => 'O campo END_BAIRRO atinge o utrapassou o máximo de caracteres.',
            'END_COMPLE' => 'O campo END_COMPLE atinge o utrapassou o máximo de caracteres.',
            'CONTATO' => 'O campo CONTATO atinge o utrapassou o máximo de caracteres.',
            'DDD_CELUL' => 'O campo DDD_CELUL atinge o utrapassou o máximo de caracteres.',
            'FONE_CELUL' => 'O campo FONE_CELUL atinge o utrapassou o máximo de caracteres.',
            'DDD_COMER' => 'O campo DDD_COMER atinge o utrapassou o máximo de caracteres.',
            'FONE_COMER' => 'O campo FONE_COMER atinge o utrapassou o máximo de caracteres.',
            'DDD_RESID' => 'O campo DDD_RESID atinge o utrapassou o máximo de caracteres.',
            'FONE_RESID' => 'O campo FONE_RESID atinge o utrapassou o máximo de caracteres.',
        ];
    }
}
