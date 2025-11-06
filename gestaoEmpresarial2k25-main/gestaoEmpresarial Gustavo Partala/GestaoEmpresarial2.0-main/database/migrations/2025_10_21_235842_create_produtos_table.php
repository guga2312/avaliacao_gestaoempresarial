<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();

            // Dados básicos
            $table->string('nome', 150);
            $table->text('descricao')->nullable(false);

            // Preço: 10,2 (até 99.999.999,99). Valide não-negativo na camada de aplicação.
            $table->decimal('preco', 10, 2);

            // Caminho da imagem no storage público (ex.: "produtos/uuid.jpg")
            $table->string('imagem', 255);

            $table->timestamps();

            // Opcional: se pesquisar muito por nome, crie um índice
            // $table->index('nome');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
