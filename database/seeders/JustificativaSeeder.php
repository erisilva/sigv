<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JustificativaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $justificativas = [
            'Termino de contrato',
            'Rescisão antecipada',
            'Exoneração',
            'Aposentadoria',
            'Licença sem vencimentos',
            'Licença maternidade',
            'Cedido TRE',
            'Licença saúde',
            'Afastamento preliminar a aposentadoria',
            'Nova demanda',
            'Aumento do quadro de rh',
        ];

        foreach ($justificativas as $justificativa) {
            \App\Models\Justificativa::create([
                'descricao' => $justificativa,
            ]);
        }
    }
}
