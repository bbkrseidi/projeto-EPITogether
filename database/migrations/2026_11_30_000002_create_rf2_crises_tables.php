<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adolescente_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('autor_id')->constrained('utilizadores');
            $table->dateTime('data_hora');
            $table->unsignedInteger('duracao_segundos')->nullable();
            $table->string('tipo_movimento', 120)->nullable();
            $table->enum('estado_consciencia', ['consciente', 'confuso', 'inconsciente'])->nullable();
            $table->text('outras_manifestacoes')->nullable();
            $table->text('possiveis_causas')->nullable();
            $table->string('local', 120)->nullable();
            $table->string('atividade', 120)->nullable();
            $table->text('observacoes')->nullable();
            $table->string('depois_da_crise', 160)->nullable();
            $table->unsignedInteger('recuperacao_minutos')->nullable();
            $table->dateTime('familia_avisada_em')->nullable();
            $table->timestamps();

            $table->index(['adolescente_id', 'data_hora'], 'ix_crises_adol_data');
        });

        Schema::create('videos_crise', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crise_id')->constrained('crises')->cascadeOnDelete();
            $table->foreignId('autor_id')->constrained('utilizadores');
            $table->string('caminho', 255);
            $table->decimal('tamanho_mb', 6, 2)->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos_crise');
        Schema::dropIfExists('crises');
    }
};
