<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaoSalario extends Model
{
    protected $table = 'cao_salario';
    public $timestamps = false;

    protected $fillable = [
        'co_usuario',
        'dt_alteracao',
        'brut_salario',
        'liq_salario',
    ];

    protected $casts = [
        'dt_alteracao' => 'date',
        'brut_salario' => 'float',
        'liq_salario' => 'float',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(CaoUsuario::class, 'co_usuario', 'co_usuario');
    }
}