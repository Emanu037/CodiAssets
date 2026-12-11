<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatrimonioChamadoHistorico extends Model
{
    use HasFactory;

    protected $table = 'patrimonio_chamado_historico';

    protected $fillable = [
        'patrimonio_numero',
        'chamado_id',
        'data_vinculo',
        'tipo_vinculo',
    ];

    protected $casts = [
        'data_vinculo' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relação com o patrimônio
     */
    public function patrimonio()
    {
        return $this->belongsTo(Patrimonio::class, 'patrimonio_numero', 'numero');
    }

    /**
     * Relação com o chamado
     */
    public function chamado()
    {
        return $this->belongsTo(Chamado::class, 'chamado_id');
    }

    /**
     * Scope para vínculos atuais
     */
    public function scopeAtuais($query)
    {
        return $query->where('tipo_vinculo', 'ATUAL');
    }

    /**
     * Scope para vínculos históricos
     */
    public function scopeHistoricos($query)
    {
        return $query->where('tipo_vinculo', 'HISTORICO');
    }

    /**
     * Accessor para tipo de vínculo formatado
     */
    public function getTipoVinculoDisplayAttribute()
    {
        return [
            'ATUAL' => 'Atual',
            'HISTORICO' => 'Histórico'
        ][$this->tipo_vinculo] ?? $this->tipo_vinculo;
    }
}