<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cadastros_professores', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('profissao')->nullable();
            $table->string('email')->nullable();
            $table->string('telefone')->nullable();
            $table->string('cpf', 14)->unique();
            $table->string('modalidade', 100);
            $table->json('especialidades');
            $table->text('biografia');
            $table->string('horario_trabalho', 100);
            $table->string('foto')->nullable();
            $table->string('status', 20)->default('pendente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadastros_professores');
    }
};
