<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermissaoSistema extends Model
{
    protected $table = 'permissao_sistema';
    public $timestamps = false;

    protected $fillable = [
        'co_usuario',
        'co_tipo_usuario',
        'co_sistema',
        'in_ativo',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(CaoUsuario::class, 'co_usuario', 'co_usuario');
    }
}