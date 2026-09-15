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
        Schema::table('solicitacaos', function (Blueprint $table) {
            $table->foreignId('classificacao_id')
                ->default(1)
                ->after('situacao_id')
                ->constrained('classificacaos')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('solicitacaos', function (Blueprint $table) {
            $table->dropForeign(['classificacao_id']);
            $table->dropColumn('classificacao_id');
        });
    }
};

