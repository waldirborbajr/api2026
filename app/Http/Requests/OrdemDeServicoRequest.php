<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrdemDeServicoRequest extends FormRequest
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
            'ID_CLIENTE' => 'required',
            'ID_OBJETO' => 'required',
            'DEFEITO' => 'required|max:100',
            'IDENT1' => 'max:40',
            'IDENT2' => 'max:40',
            'IDENT3' => 'max:40',
            'IDENT4' => 'max:40',
        ];
    }


    public function messages()
    {
        return [
            'ID_CLIENTE.required' => 'Por favor, insira um cliente.',
            'ID_OBJETO.required' => 'Selecione um objeto para a Ordem de Serviço.',
            'DEFEITO.required' => 'Informe o problema relatado pelo cliente',
            'DEFEITO.max' => 'O defeito não pode ter mais de 100 caracteres',
            'IDENT1.max' => 'O Modelo não pode ter mais de 40 caracteres',
            'IDENT2.max' => 'O Serial não pode ter mais de 40 caracteres',
            'IDENT3.max' => 'O Acessórios não pode ter mais de 40 caracteres',
            'IDENT4.max' => 'O Prisma não pode ter mais de 40 caracteres',
        ];
    }
}
