<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produto extends Model
{
    use HasFactory, SoftDeletes;

    // Opcional: o Laravel já inferiria "produtos"
    protected $table = 'produtos';

    protected $fillable = ['nome', 'descricao', 'preco', 'imagem'];

    protected $casts = [
        'preco'      => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * (Opcional) Normaliza preço quando vier como string com vírgula.
     * Ex.: "12,50" -> "12.50". Ajuste se não precisar desse comportamento.
     */
    protected function preco(): Attribute
    {
        return Attribute::make(
            set: function ($v) {
                if (is_string($v)) {
                    // remove qualquer caractere que não seja dígito, ponto, vírgula ou sinal
                    $v = preg_replace('/[^\d,\.\-]/', '', $v);
                    // troca vírgula por ponto (pt-BR -> en-US)
                    $v = str_replace(',', '.', $v);
                }
                return $v;
            }
        );
    }

    /**
     * (Opcional) URL pública da imagem já resolvida para /storage.
     */
    protected function imagemUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->imagem ? asset('storage/' . $this->imagem) : null,
        );
    }
}
