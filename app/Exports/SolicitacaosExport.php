<?php

namespace App\Exports;

use App\Models\Solicitacao;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class SolicitacaosExport implements FromQuery, WithHeadings
{
    use Exportable;

    /**
    * @return \Illuminate\Support\Collection
    *
    * php artisan make:export SolicitacaosExport --model=Solicitacao
    *
    * https://laravel-excel.com/
    *
    *
    */

    private $filter;

    public function __construct($filter)
    {
        $this->filter = $filter;
    }

    public function query()
    {
        return Solicitacao::query()
            ->select('solicitacaos.sei',
                        'solicitacaos.cargo',
                        'solicitacaos.unidade',
                        'solicitacaos.superintendencia',
                        'solicitacaos.gestor',
                        'justificativas.descricao as justificativa',
                        'solicitacaos.justificativa_descricao',
                        'situacaos.descricao as situacao',
                        'solicitacaos.resolutiva',
                        'solicitacaos.servidor_substituido',
                        'classificacaos.descricao as classificacao'
                    )
            ->join('justificativas', 'justificativas.id', '=', 'solicitacaos.justificativa_id')
            ->join('situacaos', 'situacaos.id', '=', 'solicitacaos.situacao_id')
            ->join('classificacaos', 'classificacaos.id', '=', 'solicitacaos.classificacao_id')
            ->orderBy('solicitacaos.sei', 'asc')
            ->filter($this->filter);
    }

    public function headings(): array
    {
        return [
            "SEI",
            "Cargo",
            "Unidade",
            "Superintendência",
            "Gestor",
            "Justificativa",
            "Descrição da Justificativa",
            "Situação",
            "Resolutiva",
            "Servidor Substituído",
            "Classificação"
        ];
    }
}
