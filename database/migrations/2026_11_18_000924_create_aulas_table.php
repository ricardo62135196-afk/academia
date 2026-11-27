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
        Schema::create('aulas', function (Blueprint $table): void {
            $table->id();
            $table->integer('professor_id');
            $table->foreign('professor_id')->references('id')->on('professores')->cascadeOnDelete();
            $table->string('titulo', 120);
            $table->string('modalidade', 100);
            $table->text('descricao')->nullable();
            $table->dateTime('inicio_em')->index();
            $table->unsignedSmallInteger('duracao_minutos');
            $table->unsignedSmallInteger('vagas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aulas');
    }
};
