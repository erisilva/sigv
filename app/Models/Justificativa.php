<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Justificativa extends Model
{
    protected $fillable = [
        'descricao',
    ];

    public function solicitacaos()
    {
        return $this->hasMany(Solicitacao::class);
    }


}
