<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaoOs extends Model
{
    protected $table = 'cao_os';
    protected $primaryKey = 'co_os';
    public $timestamps = false;

    protected $fillable = [
        'co_sistema',
        'co_usuario',
        'ds_os',
        'dt_inicio',
        'dt_fim',
    ];

    protected $casts = [
        'dt_inicio' => 'date',
        'dt_fim' => 'date',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(CaoUsuario::class, 'co_usuario', 'co_usuario');
    }

    public function faturas(): HasMany
    {
        return $this->hasMany(CaoFatura::class, 'co_os', 'co_os');
    }
}