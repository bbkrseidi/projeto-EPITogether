<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sinais_sintomas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adolescente_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('autor_id')->constrained('utilizadores');
            $table->dateTime('data_hora');
            $table->string('sintomas', 255);
            $table->string('possiveis_causas', 255)->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sinais_sintomas');
    }
};
