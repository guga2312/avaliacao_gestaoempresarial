<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();

            // Identificação
            $table->string('nome', 100);
            $table->string('sobrenome', 100);

            // Documentos/contato
            $table->char('cpf', 11)->unique();
            $table->string('email', 150)->unique();

            // Endereço
            $table->char('cep', 8);
            $table->string('logradouro', 150);
            $table->string('bairro', 100);
            $table->string('cidade', 100);
            $table->char('uf', 2);

            // Metadados
            $table->timestamps();
            // Opcional: $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
