<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilizadores', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120);
            $table->string('email', 160)->unique();
            $table->string('password');
            $table->enum('tipo', ['adolescente', 'pais', 'saude', 'educacao']);
            $table->date('data_nascimento')->nullable();
            $table->string('telefone', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('ligacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adolescente_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('membro_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->enum('estado', ['pendente', 'ativa', 'recusada', 'revogada'])->default('pendente');
            $table->enum('tipo_acesso', ['familia', 'saude', 'escola']);
            $table->string('relacao', 60)->nullable();
            $table->string('instituicao', 160)->nullable();
            $table->foreignId('pedido_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->boolean('consentimento_pais')->default(false);
            $table->boolean('consentimento_adolescente')->default(false);
            $table->timestamps();

            $table->unique(['adolescente_id', 'membro_id'], 'uq_ligacao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ligacoes');
        Schema::dropIfExists('utilizadores');
    }
};
