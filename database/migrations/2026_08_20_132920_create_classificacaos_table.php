<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Database\Seeders\ClassificacaoSeeder;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('classificacaos', function (Blueprint $table) {
            $table->id();
            $table->string('descricao', 200);
            $table->timestamps();
        });

        // Popula a tabela classificacaos com os registros padrão (ID 1 = 'Não definido', etc)
        (new ClassificacaoSeeder())->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classificacaos');
    }
};

