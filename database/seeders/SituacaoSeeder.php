<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SituacaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $situacoes = [
            'COOAF Aprovado',
            'COOAF Reprovado',
            'COOAF Suspenso',
            'Incluído no PSS',
            'Indeferido',
        ];

        foreach ($situacoes as $situacao) {
            \App\Models\Situacao::create([
                'descricao' => $situacao,
            ]);
        }
    }
}
