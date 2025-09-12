<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotaFiscalRequest extends FormRequest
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
            "ID_OS" => "required",
            "CFOP" => "required",
            "TIPO" => "required",
            "VENDEDOR_ID" => "required",
            "CLIENTE_ID" => "required",
            "CSOSN" => "required",
            "DATA_EMISSAO" => "required|date_format:d-m-Y",
            "DATA_SAIDA" => "required|date_format:d-m-Y",
            "HORA_SAIDA" => "required|date_format:H:i:s",
        ];
    }

    public function messages()
    {
        return [
            "DATA_EMISSAO.required" => "Data de emissão é obrigatório",
            "DATA_EMISSAO.date_format" => "Data de emissão com formato inválido",
            "DATA_SAIDA.required" => "Data de saída é obrigatório",
            "DATA_SAIDA.date_format" => "Data de saída com formato inválido",
            "HORA_SAIDA.required" => "Hora de saída é obrigatório",
            "HORA_SAIDA.date_format" => "Hora de saída inválido",
        ];
    }
}
