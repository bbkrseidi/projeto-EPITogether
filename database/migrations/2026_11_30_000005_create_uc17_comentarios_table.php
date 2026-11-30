<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comentarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adolescente_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('autor_id')->constrained('utilizadores');
            $table->enum('comentavel_type', ['crise', 'sinal_sintoma', 'evento']);
            $table->unsignedBigInteger('comentavel_id');
            $table->text('texto');
            $table->timestamps();

            $table->index(['comentavel_type', 'comentavel_id'], 'ix_comentarios_registo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comentarios');
    }
};
