<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adolescente_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('criado_por')->constrained('utilizadores');
            $table->enum('tipo', ['consulta', 'exame', 'outro']);
            $table->string('titulo', 160);
            $table->dateTime('inicio');
            $table->dateTime('fim')->nullable();
            $table->string('local', 160)->nullable();
            $table->string('profissional', 120)->nullable();
            $table->timestamps();

            $table->index(['adolescente_id', 'inicio'], 'ix_eventos_adol_inicio');
        });

        Schema::create('notas_evento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('autor_id')->constrained('utilizadores');
            $table->text('texto');
            $table->timestamp('created_at')->nullable()->useCurrent();
        });

        Schema::create('confirmacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('utilizador_id')->constrained('utilizadores');
            $table->boolean('realizado');
            $table->timestamp('confirmado_em')->nullable()->useCurrent();
        });

        Schema::create('medicacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adolescente_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('criado_por')->constrained('utilizadores');
            $table->string('nome', 120);
            $table->string('dose', 60)->nullable();
            $table->date('data_inicio');
            $table->date('data_fim')->nullable();
            $table->unsignedInteger('stock')->nullable();
            $table->unsignedInteger('alerta_stock')->default(5);
            $table->timestamps();
        });

        Schema::create('horarios_medicacao', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicacao_id')->constrained('medicacoes')->cascadeOnDelete();
            $table->time('hora');

            $table->unique(['medicacao_id', 'hora'], 'uq_horario');
        });

        Schema::create('tomas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicacao_id')->constrained('medicacoes')->cascadeOnDelete();
            $table->dateTime('prevista_para');
            $table->enum('estado', ['pendente', 'tomada', 'falhada'])->default('pendente');
            $table->foreignId('confirmada_por')->nullable()->constrained('utilizadores');
            $table->dateTime('confirmada_em')->nullable();

            $table->unique(['medicacao_id', 'prevista_para'], 'uq_toma');
        });

        Schema::create('lembretes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilizador_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->enum('tipo', ['toma', 'consulta', 'toma_falhada', 'stock']);
            $table->unsignedInteger('antecedencia_min')->default(15);
            $table->enum('canal', ['push', 'email'])->default('push');
            $table->boolean('ativo')->default(true);

            $table->unique(['utilizador_id', 'tipo', 'canal'], 'uq_lembrete');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lembretes');
        Schema::dropIfExists('tomas');
        Schema::dropIfExists('horarios_medicacao');
        Schema::dropIfExists('medicacoes');
        Schema::dropIfExists('confirmacoes');
        Schema::dropIfExists('notas_evento');
        Schema::dropIfExists('eventos');
    }
};
