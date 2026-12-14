<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alojamento extends Model
{
    protected $table = 'alojamentos';

    protected $fillable = [
        'cidade_id',
        'nome',
        'morada',
        'tipologia',
        'preco_noite',
        'capacidade',
        'descricao'
    ];

    public function cidade(): BelongsTo
    {
        return $this->belongsTo(Cidade::class);
    }
}