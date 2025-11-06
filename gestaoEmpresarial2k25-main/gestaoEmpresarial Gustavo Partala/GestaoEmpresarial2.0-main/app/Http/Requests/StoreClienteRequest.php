<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome'       => ['bail','required','string','max:100'],
            'sobrenome'  => ['bail','required','string','max:100'],

            // Após a sanitização, exigimos exatamente 11 dígitos
            'cpf'        => ['bail','required','digits:11','unique:clientes,cpf'],

            // Normalizamos para minúsculas; validação inclui DNS (cuidado em dev offline)
            'email'      => ['bail','required','email:rfc,dns','max:150','unique:clientes,email'],

            // Após sanitização, exigimos 8 dígitos
            'cep'        => ['bail','required','digits:8'],

            'logradouro' => ['bail','required','string','max:150'],
            'bairro'     => ['bail','required','string','max:100'],
            'cidade'     => ['bail','required','string','max:100'],

            // Sempre 2 chars (UF) em maiúsculas
            'uf'         => ['bail','required','string','size:2'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'cpf'   => preg_replace('/\D/', '', (string) $this->input('cpf')),
            'cep'   => preg_replace('/\D/', '', (string) $this->input('cep')),
            'uf'    => strtoupper((string) $this->input('uf')),
            'email' => strtolower(trim((string) $this->input('email'))),
        ]);
    }

    // Opcional: nomes amigáveis nos erros
    public function attributes(): array
    {
        return [
            'cpf' => 'CPF',
            'cep' => 'CEP',
            'uf'  => 'UF',
        ];
    }

    // Opcional: mensagens específicas
    public function messages(): array
    {
        return [
            'cpf.digits' => 'O CPF deve conter exatamente 11 dígitos.',
            'cep.digits' => 'O CEP deve conter exatamente 8 dígitos.',
            'cpf.unique' => 'Já existe um cliente cadastrado com este CPF.',
            'email.unique' => 'Já existe um cliente cadastrado com este e-mail.',
        ];
    }
}
