<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classificacao extends Model
{
    protected $fillable = [
        'descricao',
    ];

    // uma classificacao pode ter muitas solicitacoes
    public function solicitacoes(): HasMany
    {
        return $this->hasMany(Solicitacao::class);
    }
}
