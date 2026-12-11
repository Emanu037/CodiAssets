<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatrimonioProprietario extends Model
{
    protected $table = 'patrimonio_proprietarios';

    // Se a chave primária não for auto-incremento
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'patrimonio_numero', // Este campo é obrigatório
        'proprietario_id',
        'data_inicio',
        'data_fim',
        'tipo_vinculo'
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    /**
     * Relacionamento com o patrimônio
     */
    public function patrimonio(): BelongsTo
    {
        return $this->belongsTo(Patrimonio::class, 'patrimonio_numero', 'numero');
    }

    /**
     * Relacionamento com o proprietário
     */
    public function proprietario(): BelongsTo
    {
        return $this->belongsTo(Proprietario::class, 'proprietario_id');
    }
}