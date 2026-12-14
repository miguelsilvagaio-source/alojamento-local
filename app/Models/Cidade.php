<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cidade extends Model
{
    protected $table = 'cidades';

    protected $fillable = [
        'nome',
        'distrito',
        'descricao'
    ];

    public function alojamentos(): HasMany
    {
        return $this->hasMany(Alojamento::class);
    }
}