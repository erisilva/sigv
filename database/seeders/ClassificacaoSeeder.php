<?php

namespace Database\Seeders;

use App\Models\Classificacao;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassificacaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classificacoes = [
            1 => 'Não definido',
            2 => 'Vaga real',
            3 => 'Vaga temporária',
        ];

        foreach ($classificacoes as $id => $descricao) {
            Classificacao::updateOrCreate(
                ['id' => $id],
                ['descricao' => $descricao]
            );
        }
    }
}

