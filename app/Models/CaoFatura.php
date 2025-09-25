<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaoFatura extends Model
{
    protected $table = 'cao_fatura';
    protected $primaryKey = 'co_fatura';
    public $timestamps = false;

    protected $fillable = [
        'co_cliente',
        'co_sistema', 
        'co_os',
        'valor',
        'data_emissao',
        'comissao_cn',
        'total_imp_inc',
    ];

    protected $casts = [
        'data_emissao' => 'date',
        'valor' => 'float',
        'comissao_cn' => 'float',
        'total_imp_inc' => 'float',
    ];

    public function os(): BelongsTo
    {
        return $this->belongsTo(CaoOs::class, 'co_os', 'co_os');
    }
}