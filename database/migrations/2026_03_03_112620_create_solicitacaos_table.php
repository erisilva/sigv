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
        Schema::create('solicitacaos', function (Blueprint $table) {
            $table->id();
            $table->string('sei')->nullable();
            $table->string('cargo');
            $table->string('unidade');
            $table->string('superintendencia');
            $table->string('gestor'); // gestor solicitante
            $table->foreignId('justificativa_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->text('justificativa_descricao');
            $table->foreignId('situacao_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('resolutiva')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('solicitacaos', function (Blueprint $table) {
            $table->dropForeign(['situacao_id']);
            $table->dropForeign(['justificativa_id']);
        });

        Schema::dropIfExists('solicitacaos');
    }
};
