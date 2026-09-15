<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Solicitacao extends Model
{
    protected $fillable = [
        'sei',
        'cargo',
        'unidade',
        'superintendencia',
        'gestor',
        'justificativa_id',
        'justificativa_descricao',
        'situacao_id',
        'classificacao_id',
        'resolutiva',
        'servidor_substituido',
        'justificativa_descricao',
    ];


    public function justificativa() : BelongsTo
    {
        return $this->belongsTo(Justificativa::class);
    }

    public function situacao() : BelongsTo
    {
        return $this->belongsTo(Situacao::class);
    }

    public function classificacao() : BelongsTo
    {
        return $this->belongsTo(Classificacao::class);
    }

     /**
     * Scope a query to filter solicitacaos based on request parameters and session values.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filters
     * @return void
      */

    public function scopeFilter($query, array $filters): void
    {
        // start session values if not yet initialized
        if (!session()->exists('solicitacao_sei')) {
            session(['solicitacao_sei' => '']);
        }
        if (!session()->exists('solicitacao_cargo')) {
            session(['solicitacao_cargo' => '']);
        }
        if (!session()->exists('solicitacao_unidade')) {
            session(['solicitacao_unidade' => '']);
        }
        if (!session()->exists('solicitacao_superintendencia')) {
            session(['solicitacao_superintendencia' => '']);
        }
        if (!session()->exists('solicitacao_gestor')) {
            session(['solicitacao_gestor' => '']);
        }
        if (!session()->exists('solicitacao_justificativa_id')) {
            session(['solicitacao_justificativa_id' => '']);
        }
        if (!session()->exists('solicitacao_situacao_id')) {
            session(['solicitacao_situacao_id' => '']);
        }
        if (!session()->exists('solicitacao_classificacao_id')) {
            session(['solicitacao_classificacao_id' => '']);
        }
        if (!session()->exists('solicitacao_resolutiva')) {
            session(['solicitacao_resolutiva' => '']);
        }
        if (!session()->exists('solicitacao_servidor_substituido')) {
            session(['solicitacao_servidor_substituido' => '']);
        }

        // update session values if the request has a value
        if (Arr::exists($filters, 'sei')) {
            session(['solicitacao_sei' => $filters['sei'] ?? '']);
        }

        if (Arr::exists($filters, 'cargo')) {
            session(['solicitacao_cargo' => $filters['cargo'] ?? '']);
        }

        if (Arr::exists($filters, 'unidade')) {
            session(['solicitacao_unidade' => $filters['unidade'] ?? '']);
        }

        if (Arr::exists($filters, 'superintendencia')) {
            session(['solicitacao_superintendencia' => $filters['superintendencia'] ?? '']);
        }

        if (Arr::exists($filters, 'gestor')) {
            session(['solicitacao_gestor' => $filters['gestor'] ?? '']);
        }

        if (Arr::exists($filters, 'justificativa_id')) {
            session(['solicitacao_justificativa_id' => $filters['justificativa_id'] ?? '']);
        }

        if (Arr::exists($filters, 'situacao_id')) {
            session(['solicitacao_situacao_id' => $filters['situacao_id'] ?? '']);
        }

        if (Arr::exists($filters, 'classificacao_id')) {
            session(['solicitacao_classificacao_id' => $filters['classificacao_id'] ?? '']);
        }

        if (Arr::exists($filters, 'resolutiva')) {
            session(['solicitacao_resolutiva' => $filters['resolutiva'] ?? '']);
        }

        if (Arr::exists($filters, 'servidor_substituido')) {
            session(['solicitacao_servidor_substituido' => $filters['servidor_substituido'] ?? '']);
        }

        // query if session filters are not empty
        if (trim(session()->get('solicitacao_sei')) !== '') {
            $query->where('sei', 'like', '%' . session()->get('solicitacao_sei') . '%');
        }

        if (trim(session()->get('solicitacao_cargo')) !== '') {
            $query->where('cargo', 'like', '%' . session()->get('solicitacao_cargo') . '%');
        }

        if (trim(session()->get('solicitacao_unidade')) !== '') {
            $query->where('unidade', 'like', '%' . session()->get('solicitacao_unidade') . '%');
        }

        if (trim(session()->get('solicitacao_superintendencia')) !== '') {
            $query->where('superintendencia', 'like', '%' . session()->get('solicitacao_superintendencia') . '%');
        }

        if (trim(session()->get('solicitacao_gestor')) !== '') {
            $query->where('gestor', 'like', '%' . session()->get('solicitacao_gestor') . '%');
        }

        if (trim(session()->get('solicitacao_justificativa_id')) !== '') {
            $query->where('justificativa_id', session()->get('solicitacao_justificativa_id'));
        }

        if (trim(session()->get('solicitacao_situacao_id')) !== '') {
            $query->where('situacao_id', session()->get('solicitacao_situacao_id'));
        }

        if (trim(session()->get('solicitacao_classificacao_id')) !== '') {
            $query->where('classificacao_id', session()->get('solicitacao_classificacao_id'));
        }

        if (trim(session()->get('solicitacao_resolutiva')) !== '') {
            $query->where('resolutiva', 'like', '%' . session()->get('solicitacao_resolutiva') . '%');
        }

        if (trim(session()->get('solicitacao_servidor_substituido')) !== '') {
            $query->where('servidor_substituido', 'like', '%' . session()->get('solicitacao_servidor_substituido') . '%');
        }
    }
}
