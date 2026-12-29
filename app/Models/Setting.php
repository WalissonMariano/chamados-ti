<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Setting extends Model
{
    protected $fillable = [
        'is_production',
    ];

    protected $casts = [
        'is_production' => 'boolean',
    ];

    public function auditHistories(): MorphMany
    {
        return $this->morphMany(History::class, 'auditable')->latest();
    }

    //Lê a linha única de configuração, criando o padrão de desenvolvimento se ainda não existir
    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'is_production' => false,
        ]);
    }
}
