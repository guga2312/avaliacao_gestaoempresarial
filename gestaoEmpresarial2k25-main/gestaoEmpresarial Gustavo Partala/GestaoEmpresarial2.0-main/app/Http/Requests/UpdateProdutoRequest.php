<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProdutoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nome'      => ['required','string','max:150'],
            'descricao' => ['required','string'],
            'preco'     => ['required','numeric','min:0'],
            // imagem opcional no update
            'imagem'    => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ];
    }
}
