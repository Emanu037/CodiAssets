<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proprietario extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'tipo_estabelecimento',
        'nome',
        'matricula',
        'lotacao',
        'endereco',
        'ramal',
        'email',
        'situacao'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Constantes para melhor organização
    public const TIPO_PROFESSOR = 'professor';
    public const TIPO_ESTABELECIMENTO = 'estabelecimento';
    
    public const SITUACAO_ATIVO = 'ativo';
    public const SITUACAO_INATIVO = 'inativo';

    public const TIPOS_ESTABELECIMENTO = [
        'apae' => 'APAE',
        'cmei' => 'CMEI',
        'escola' => 'Escola',
        'externo' => 'Externo',
        'appdf' => 'APPDF',
        'aproaut' => 'APROAUT',
        'sme' => 'SME',
        'caic' => 'CAIC'
    ];

    /**
     * RELACIONAMENTOS
     */
    public function patrimonioProprietarios(): HasMany
    {
        return $this->hasMany(PatrimonioProprietario::class);
    }

    public function patrimoniosAtuais(): HasMany
    {
        return $this->hasMany(PatrimonioProprietario::class)
                    ->whereNull('data_fim');
    }

    /**
     * SCOPES
     */
    public function scopeProfessores($query)
    {
        return $query->where('tipo', self::TIPO_PROFESSOR);
    }

    public function scopeEstabelecimentos($query)
    {
        return $query->where('tipo', self::TIPO_ESTABELECIMENTO);
    }

    public function scopeAtivos($query)
    {
        return $query->where('situacao', self::SITUACAO_ATIVO);
    }

    public function scopeInativos($query)
    {
        return $query->where('situacao', self::SITUACAO_INATIVO);
    }

    public function scopeSearch($query, ?string $search)
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function($q) use ($search) {
            $q->where('nome', 'like', "%{$search}%")
              ->orWhere('matricula', 'like', "%{$search}%")
              ->orWhere('lotacao', 'like', "%{$search}%")
              ->orWhere('endereco', 'like', "%{$search}%")
              ->orWhere('ramal', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('tipo_estabelecimento', 'like', "%{$search}%");
        });
    }

    public function scopePorTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * ATTRIBUTES (Accessors/Mutators)
     */
    public function getTipoFormatadoAttribute(): string
    {
        return $this->tipo === self::TIPO_PROFESSOR ? 'Professor' : 'Estabelecimento';
    }

    public function getTipoEstabelecimentoLabelAttribute(): ?string
    {
        return self::TIPOS_ESTABELECIMENTO[$this->tipo_estabelecimento] ?? null;
    }

    public function getSituacaoFormatadaAttribute(): string
    {
        return $this->situacao === self::SITUACAO_ATIVO ? 'Ativo' : 'Inativo';
    }

    public function getEhProfessorAttribute(): bool
    {
        return $this->tipo === self::TIPO_PROFESSOR;
    }

    public function getEhEstabelecimentoAttribute(): bool
    {
        return $this->tipo === self::TIPO_ESTABELECIMENTO;
    }

    public function getEstaAtivoAttribute(): bool
    {
        return $this->situacao === self::SITUACAO_ATIVO;
    }

    /**
     * MÉTODOS DE BUSINESS LOGIC
     */
    public function podeSerExcluido(): bool
    {
        return !$this->patrimoniosAtuais()->exists() && 
               !$this->patrimonioProprietarios()->exists();
    }

    public function totalPatrimoniosAtuais(): int
    {
        return $this->patrimoniosAtuais()->count();
    }

    public function totalPatrimoniosHistorico(): int
    {
        return $this->patrimonioProprietarios()->count();
    }

    public function ativar(): bool
    {
        return $this->update(['situacao' => self::SITUACAO_ATIVO]);
    }

    public function inativar(): bool
    {
        return $this->update(['situacao' => self::SITUACAO_INATIVO]);
    }

    /**
     * MÉTODOS ESTÁTICOS
     */
    public static function getTiposEstabelecimentoOptions(): array
    {
        return collect(self::TIPOS_ESTABELECIMENTO)
            ->map(function ($label, $value) {
                return [
                    'value' => $value,
                    'label' => $label
                ];
            })
            ->values()
            ->toArray();
    }

    public static function getSituacoesOptions(): array
    {
        return [
            ['value' => self::SITUACAO_ATIVO, 'label' => 'Ativo'],
            ['value' => self::SITUACAO_INATIVO, 'label' => 'Inativo']
        ];
    }

    /**
     * EVENTOS DO MODEL
     */
    protected static function boot()
    {
        parent::boot();

        // Garantir que matricula seja única apenas para professores
        static::saving(function ($proprietario) {
            if ($proprietario->ehEstabelecimento) {
                $proprietario->matricula = null;
            }
        });

        // Definir situação padrão como ativo
        static::creating(function ($proprietario) {
            if (empty($proprietario->situacao)) {
                $proprietario->situacao = self::SITUACAO_ATIVO;
            }
        });
    }
}