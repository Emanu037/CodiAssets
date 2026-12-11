<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chamado extends Model
{
    const STATUS_ABERTO = 'ABERTO';
    const STATUS_EM_ANDAMENTO = 'EM_ANDAMENTO';
    const STATUS_AGUARDANDO_RETORNO = 'AGUARDANDO_RETORNO';
    const STATUS_RESOLVIDO = 'RESOLVIDO';

    protected $fillable = [
        'patrimonio_numero',
        'proprietario_id',
        'titulo',
        'descricao',
        'telefone',
        'status',
        'data_abertura',
        'data_fechamento'
    ];

    protected $casts = [
        'data_abertura' => 'datetime',
        'data_fechamento' => 'datetime',
    ];

    /**
     * =============================================
     * RELACIONAMENTOS
     * =============================================
     */

    /**
     * Relação com o proprietário
     */
    public function proprietario(): BelongsTo
    {
        return $this->belongsTo(Proprietario::class, 'proprietario_id');
    }

    /**
     * Relação com o patrimônio
     */
    public function patrimonio(): BelongsTo
    {
        return $this->belongsTo(Patrimonio::class, 'patrimonio_numero', 'numero');
    }

    /**
     * =============================================
     * MÉTODOS ESTÁTICOS - LISTAS E CONFIGURAÇÕES
     * =============================================
     */

    public static function getStatus()
    {
        return [
            self::STATUS_ABERTO => 'Aberto',
            self::STATUS_EM_ANDAMENTO => 'Em Andamento',
            self::STATUS_AGUARDANDO_RETORNO => 'Aguardando Retorno',
            self::STATUS_RESOLVIDO => 'Resolvido',
        ];
    }

    public static function getStatusAtivos()
    {
        return [
            self::STATUS_ABERTO,
            self::STATUS_EM_ANDAMENTO,
            self::STATUS_AGUARDANDO_RETORNO,
        ];
    }

    /**
     * =============================================
     * SCOPES
     * =============================================
     */

    public function scopeDoStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeAbertos($query)
    {
        return $query->where('status', '!=', self::STATUS_RESOLVIDO);
    }

    public function scopeAtivos($query)
    {
        return $query->whereIn('status', self::getStatusAtivos());
    }

    public function scopeResolvidos($query)
    {
        return $query->where('status', self::STATUS_RESOLVIDO);
    }

    public function scopePorPatrimonio($query, $patrimonioNumero)
    {
        return $query->where('patrimonio_numero', $patrimonioNumero);
    }

    public function scopePorProprietario($query, $proprietarioId)
    {
        return $query->where('proprietario_id', $proprietarioId);
    }

    public function scopeRecentes($query, $dias = 7)
    {
        return $query->where('data_abertura', '>=', now()->subDays($dias));
    }

    public function scopeBuscar($query, $termo)
    {
        return $query->where('titulo', 'like', "%{$termo}%")
            ->orWhere('descricao', 'like', "%{$termo}%")
            ->orWhere('id', 'like', "%{$termo}%")
            ->orWhereHas('patrimonio', function ($q) use ($termo) {
                $q->where('numero', 'like', "%{$termo}%")
                  ->orWhere('marca_modelo', 'like', "%{$termo}%")
                  ->orWhere('service_tag', 'like', "%{$termo}%");
            })
            ->orWhereHas('proprietario', function ($q) use ($termo) {
                $q->where('nome', 'like', "%{$termo}%")
                  ->orWhere('matricula', 'like', "%{$termo}%");
            });
    }

    /**
     * =============================================
     * ACCESSORS
     * =============================================
     */

    public function getStatusDisplayAttribute(): string
    {
        return self::getStatus()[$this->status] ?? $this->status;
    }

    public function getEstaAbertoAttribute(): bool
    {
        return $this->status != self::STATUS_RESOLVIDO;
    }

    public function getEstaAtivoAttribute(): bool
    {
        return in_array($this->status, self::getStatusAtivos());
    }

    public function getTempoAbertoAttribute(): ?string
    {
        if ($this->data_abertura) {
            $dataFim = $this->data_fechamento ?: now();
            $diferenca = $this->data_abertura->diff($dataFim);
            
            if ($diferenca->y > 0) {
                return $diferenca->y . ' ano' . ($diferenca->y > 1 ? 's' : '');
            } elseif ($diferenca->m > 0) {
                return $diferenca->m . ' mes' . ($diferenca->m > 1 ? 'es' : '');
            } elseif ($diferenca->d > 0) {
                return $diferenca->d . ' dia' . ($diferenca->d > 1 ? 's' : '');
            } elseif ($diferenca->h > 0) {
                return $diferenca->h . ' hora' . ($diferenca->h > 1 ? 's' : '');
            } else {
                return $diferenca->i . ' minuto' . ($diferenca->i > 1 ? 's' : '');
            }
        }
        
        return null;
    }

    public function getTempoAbertoDetalhadoAttribute(): ?string
    {
        if (!$this->data_abertura) {
            return null;
        }

        $dataFim = $this->data_fechamento ?: now();
        $diferenca = $this->data_abertura->diff($dataFim);

        $partes = [];
        
        if ($diferenca->y > 0) {
            $partes[] = $diferenca->y . ' ano' . ($diferenca->y > 1 ? 's' : '');
        }
        if ($diferenca->m > 0) {
            $partes[] = $diferenca->m . ' mes' . ($diferenca->m > 1 ? 'es' : '');
        }
        if ($diferenca->d > 0) {
            $partes[] = $diferenca->d . ' dia' . ($diferenca->d > 1 ? 's' : '');
        }
        if ($diferenca->h > 0) {
            $partes[] = $diferenca->h . ' hora' . ($diferenca->h > 1 ? 's' : '');
        }
        if ($diferenca->i > 0 && count($partes) < 2) {
            $partes[] = $diferenca->i . ' minuto' . ($diferenca->i > 1 ? 's' : '');
        }

        return implode(', ', $partes) ?: 'Menos de 1 minuto';
    }

    public function getPrioridadeAttribute(): string
    {
        if (!$this->data_abertura) {
            return 'baixa';
        }

        $diasAberto = $this->data_abertura->diffInDays(now());

        if ($diasAberto > 7) {
            return 'alta';
        } elseif ($diasAberto > 3) {
            return 'media';
        } else {
            return 'baixa';
        }
    }

    public function getCorPrioridadeAttribute(): string
    {
        $cores = [
            'alta' => 'danger',
            'media' => 'warning',
            'baixa' => 'success'
        ];

        return $cores[$this->prioridade] ?? 'secondary';
    }

    public function getCorStatusAttribute(): string
    {
        $cores = [
            self::STATUS_ABERTO => 'primary',
            self::STATUS_EM_ANDAMENTO => 'warning',
            self::STATUS_AGUARDANDO_RETORNO => 'info',
            self::STATUS_RESOLVIDO => 'success'
        ];

        return $cores[$this->status] ?? 'secondary';
    }

    public function getIconeStatusAttribute(): string
    {
        $icones = [
            self::STATUS_ABERTO => 'clock',
            self::STATUS_EM_ANDAMENTO => 'gear',
            self::STATUS_AGUARDANDO_RETORNO => 'hourglass',
            self::STATUS_RESOLVIDO => 'check-circle'
        ];

        return $icones[$this->status] ?? 'question';
    }

    /**
     * =============================================
     * MÉTODOS DE AÇÃO
     * =============================================
     */

    /**
     * Fechar o chamado e atualizar status do patrimônio
     */
    public function fechar()
    {
        $this->update([
            'status' => self::STATUS_RESOLVIDO,
            'data_fechamento' => now()
        ]);

        // Atualizar status do patrimônio
        $this->atualizarStatusPatrimonio();
    }

    /**
     * Reabrir o chamado e atualizar status do patrimônio
     */
    public function reabrir()
    {
        $this->update([
            'status' => self::STATUS_EM_ANDAMENTO,
            'data_fechamento' => null
        ]);

        // Atualizar status do patrimônio
        $this->atualizarStatusPatrimonio();
    }

    /**
     * Atualizar status do patrimônio associado
     */
    public function atualizarStatusPatrimonio(): void
    {
        if ($this->patrimonio) {
            $this->patrimonio->atualizarStatusBaseadoEmChamados();
        }
    }

    /**
     * Mover chamado para outro patrimônio
     */
    public function moverParaPatrimonio($novoPatrimonioNumero)
    {
        $patrimonioAntigo = $this->patrimonio;

        $this->update([
            'patrimonio_numero' => $novoPatrimonioNumero
        ]);

        // Atualizar status dos patrimônios (antigo e novo)
        if ($patrimonioAntigo) {
            $patrimonioAntigo->atualizarStatusBaseadoEmChamados();
        }

        if ($this->patrimonio && $this->patrimonio->numero !== ($patrimonioAntigo->numero ?? null)) {
            $this->patrimonio->atualizarStatusBaseadoEmChamados();
        }

        return $this;
    }

    /**
     * Verificar se pode ser excluído
     */
    public function podeExcluir(): bool
    {
        // Adicione regras de negócio aqui se necessário
        // Por exemplo: verificar permissões, se não tem dependências, etc.
        return true;
    }

    /**
     * Verificar se está atrasado
     */
    public function estaAtrasado(): bool
    {
        if (!$this->data_abertura || $this->status === self::STATUS_RESOLVIDO) {
            return false;
        }

        $diasAberto = $this->data_abertura->diffInDays(now());
        return $diasAberto > 7;
    }

    /**
     * Obter dias em aberto
     */
    public function getDiasEmAbertoAttribute(): int
    {
        if (!$this->data_abertura || $this->status === self::STATUS_RESOLVIDO) {
            return 0;
        }

        return $this->data_abertura->diffInDays(now());
    }

    /**
     * =============================================
     * EVENTOS DO MODEL (BOOT)
     * =============================================
     */

    protected static function boot()
    {
        parent::boot();

        // Validações antes de salvar
        static::saving(function ($chamado) {
            // Se status for RESOLVIDO e não tiver data_fechamento, definir como agora
            if ($chamado->status == self::STATUS_RESOLVIDO && empty($chamado->data_fechamento)) {
                $chamado->data_fechamento = now();
            }

            // Se status não for RESOLVIDO, garantir que data_fechamento está vazia
            if ($chamado->status != self::STATUS_RESOLVIDO && !empty($chamado->data_fechamento)) {
                $chamado->data_fechamento = null;
            }
        });

        // Após salvar o chamado (created ou updated) - ATUALIZAÇÃO AUTOMÁTICA DO PATRIMÔNIO
        static::saved(function ($chamado) {
            // Atualizar status do patrimônio sempre que o chamado for salvo
            $chamado->atualizarStatusPatrimonio();
        });

        // Após excluir o chamado - ATUALIZAÇÃO AUTOMÁTICA DO PATRIMÔNIO
        static::deleted(function ($chamado) {
            // Atualizar status do patrimônio após exclusão
            if ($chamado->patrimonio) {
                $chamado->patrimonio->atualizarStatusBaseadoEmChamados();
            }
        });
    }
}