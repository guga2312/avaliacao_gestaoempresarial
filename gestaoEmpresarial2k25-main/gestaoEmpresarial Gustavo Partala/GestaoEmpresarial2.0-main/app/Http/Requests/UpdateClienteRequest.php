<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $clienteId = $this->route('cliente')->id;

        return [
            'nome'       => ['required','string','max:100'],
            'sobrenome'  => ['required','string','max:100'],
            'cpf'        => ['required','string','size:11', Rule::unique('clientes','cpf')->ignore($clienteId)],
            'email'      => ['required','email:rfc','max:150', Rule::unique('clientes','email')->ignore($clienteId)],
            'cep'        => ['required','string','size:8'],
            'logradouro' => ['required','string','max:150'],
            'bairro'     => ['required','string','max:100'],
            'cidade'     => ['required','string','max:100'],
            'uf'         => ['required','string','size:2'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'cpf' => preg_replace('/\D/','', (string)$this->input('cpf')),
            'cep' => preg_replace('/\D/','', (string)$this->input('cep')),
        ]);
    }
}
