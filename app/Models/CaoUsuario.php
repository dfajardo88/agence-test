<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaoUsuario extends Model
{
    protected $table = 'cao_usuario';
    protected $primaryKey = 'co_usuario';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'co_usuario',
        'no_usuario',
        'nu_matricula',
        'dt_nascimento',
        'dt_admissao_empresa',
        'nu_cpf',
        'no_email',
        'nu_telefone',
    ];

    protected $casts = [
        'dt_nascimento' => 'date',
        'dt_admissao_empresa' => 'date',
        'dt_desligamento' => 'date',
    ];

    public function permissoes(): HasMany
    {
        return $this->hasMany(PermissaoSistema::class, 'co_usuario', 'co_usuario');
    }
}