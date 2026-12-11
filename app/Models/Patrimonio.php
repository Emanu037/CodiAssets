<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Patrimonio extends Model
{
    const TIPO_NOTEBOOK = 'notebook';
    const TIPO_OUTROS = 'outros_equipamentos';

    const STATUS_ATIVO = 'ATIVO';
    const STATUS_INATIVO = 'INATIVO';
    const STATUS_MANUTENCAO = 'MANUTENCAO';

    const CATEGORIA_DESKTOP = 'DESKTOP';
    const CATEGORIA_IMPRESSORA = 'IMPRESSORA';
    const CATEGORIA_SCANNER = 'SCANNER';
    const CATEGORIA_REDE = 'REDE';

    protected $primaryKey = 'numero';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'numero',
        'tipo',
        'marca_modelo',
        'service_tag',
        'status',
        'conta',
        'proprietario_atual_id',
        'local_atual_id',
        'categoria'
    ];

    protected $casts = [
        'numero' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * =============================================
     * MÉTODOS ESTÁTICOS - LISTAS E CONFIGURAÇÕES
     * =============================================
     */

    public static function getTipos()
    {
        return [
            self::TIPO_NOTEBOOK => 'Notebook',
            self::TIPO_OUTROS => 'Outros Equipamentos',
        ];
    }

    public static function getStatus()
    {
        return [
            self::STATUS_ATIVO => 'Ativo',
            self::STATUS_INATIVO => 'Inativo',
            self::STATUS_MANUTENCAO => 'Manutenção',
        ];
    }

    public static function getCategorias()
    {
        return [
            self::CATEGORIA_DESKTOP => 'Desktop',
            self::CATEGORIA_IMPRESSORA => 'Impressora',
            self::CATEGORIA_SCANNER => 'Scanner',
            self::CATEGORIA_REDE => 'Rede',
        ];
    }

    /**
     * =============================================
     * RELACIONAMENTOS
     * =============================================
     */

    /**
     * Proprietário atual (relacionamento direto)
     */
    public function proprietarioAtual(): BelongsTo
    {
        return $this->belongsTo(Proprietario::class, 'proprietario_atual_id');
    }

    /**
     * Local atual (estabelecimento)
     */
    public function localAtual(): BelongsTo
    {
        return $this->belongsTo(Proprietario::class, 'local_atual_id');
    }

    /**
     * Histórico de proprietários
     */
    public function patrimonioProprietarios(): HasMany
    {
        return $this->hasMany(PatrimonioProprietario::class, 'patrimonio_numero', 'numero')
                    ->orderBy('data_inicio', 'desc');
    }

    /**
     * Histórico de vínculos com chamados
     */
    public function patrimonioChamados(): HasMany
    {
        return $this->hasMany(PatrimonioChamado::class, 'patrimonio_numero', 'numero')
                    ->orderBy('data_vinculo', 'desc');
    }

    /**
     * Chamados atuais (através do histórico com vínculo ATUAL)
     */
    public function chamadosAtuais(): HasManyThrough
    {
        return $this->hasManyThrough(
            Chamado::class,
            PatrimonioChamado::class,
            'patrimonio_numero',
            'id',
            'numero',
            'chamado_id'
        )->where('patrimonio_chamados.tipo_vinculo', 'ATUAL');
    }

    /**
     * Todos os chamados (relação direta para compatibilidade)
     * Esta relação é usada na view show.blade.php
     */
    public function chamados(): HasMany
    {
        return $this->hasMany(Chamado::class, 'patrimonio_numero', 'numero')
                    ->orderBy('data_abertura', 'desc');
    }

    /**
     * Chamados em aberto (para estatísticas)
     */
    public function chamadosAbertos(): HasMany
    {
        return $this->chamados()->where('status', '!=', 'RESOLVIDO');
    }

    /**
     * Chamados ativos (ABERTO, EM_ANDAMENTO, AGUARDANDO_RETORNO)
     */
    public function chamadosAtivos(): HasMany
    {
        return $this->chamados()->whereIn('status', ['ABERTO', 'EM_ANDAMENTO', 'AGUARDANDO_RETORNO']);
    }

    /**
     * Histórico de locais
     */
    public function historicoLocais(): HasMany
    {
        return $this->hasMany(PatrimonioLocal::class, 'patrimonio_id', 'numero');
    }

    /**
     * =============================================
     * SCOPES
     * =============================================
     */

    public function scopeDoTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeDoStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeNotebooks($query)
    {
        return $query->where('tipo', self::TIPO_NOTEBOOK);
    }

    public function scopeOutrosEquipamentos($query)
    {
        return $query->where('tipo', self::TIPO_OUTROS);
    }

    public function scopeComChamadosAtuais($query)
    {
        return $query->whereHas('chamados', function($q) {
            $q->where('status', '!=', 'RESOLVIDO');
        });
    }

    public function scopeSemChamadosAtuais($query)
    {
        return $query->whereDoesntHave('chamados', function($q) {
            $q->where('status', '!=', 'RESOLVIDO');
        });
    }

    public function scopeComChamadosAbertos($query)
    {
        return $query->whereHas('chamados', function($q) {
            $q->whereIn('status', ['ABERTO', 'EM_ANDAMENTO', 'AGUARDANDO_RETORNO']);
        });
    }

    public function scopeBuscar($query, $termo)
    {
        return $query->where('numero', 'like', "%{$termo}%")
            ->orWhere('marca_modelo', 'like', "%{$termo}%")
            ->orWhere('service_tag', 'like', "%{$termo}%")
            ->orWhereHas('proprietarioAtual', function ($q) use ($termo) {
                $q->where('nome', 'like', "%{$termo}%");
            })
            ->orWhereHas('localAtual', function ($q) use ($termo) {
                $q->where('nome', 'like', "%{$termo}%");
            })
            ->orWhereHas('chamados', function ($q) use ($termo) {
                $q->where('titulo', 'like', "%{$termo}%")
                  ->orWhere('descricao', 'like', "%{$termo}%");
            });
    }

    /**
     * =============================================
     * ACCESSORS
     * =============================================
     */

    public function getTipoDisplayAttribute(): string
    {
        return self::getTipos()[$this->tipo] ?? $this->tipo;
    }

    public function getStatusDisplayAttribute(): string
    {
        return self::getStatus()[$this->status] ?? $this->status;
    }

    public function getCategoriaDisplayAttribute(): ?string
    {
        if ($this->tipo === self::TIPO_OUTROS && $this->categoria) {
            return self::getCategorias()[$this->categoria] ?? $this->categoria;
        }
        return null;
    }

    public function getProprietarioAtualNomeAttribute(): ?string
    {
        return $this->proprietarioAtual ? $this->proprietarioAtual->nome : null;
    }

    public function getLocalAtualNomeAttribute(): ?string
    {
        return $this->localAtual ? $this->localAtual->nome : null;
    }

    /**
     * Acessor para compatibilidade com a view
     */
    public function getPatrimonioProprietarioHistoricoAttribute()
    {
        return $this->patrimonioProprietarios;
    }

    /**
     * Accessor para verificar se está em manutenção automática
     */
    public function getEstaEmManutencaoAutomaticaAttribute(): bool
    {
        return $this->chamadosAtivos()->exists();
    }

    /**
     * Accessor para status real (considerando chamados ativos)
     */
    public function getStatusRealAttribute(): string
    {
        if ($this->status === self::STATUS_INATIVO) {
            return self::STATUS_INATIVO;
        }

        return $this->esta_em_manutencao_automatica ? self::STATUS_MANUTENCAO : $this->status;
    }

    /**
     * Accessor para status display real
     */
    public function getStatusRealDisplayAttribute(): string
    {
        return self::getStatus()[$this->status_real] ?? $this->status_real;
    }

    /**
     * Estatísticas de chamados atuais (para compatibilidade com a view)
     */
    public function getEstatisticasChamadosAtuaisAttribute(): array
    {
        $chamadosAbertos = $this->chamados()->where('status', '!=', 'RESOLVIDO')->get();

        return [
            'total' => $chamadosAbertos->count(),
            'abertos' => $chamadosAbertos->where('status', 'ABERTO')->count(),
            'em_andamento' => $chamadosAbertos->where('status', 'EM_ANDAMENTO')->count(),
            'aguardando_retorno' => $chamadosAbertos->where('status', 'AGUARDANDO_RETORNO')->count(),
            'resolvidos' => $chamadosAbertos->where('status', 'RESOLVIDO')->count(),
        ];
    }

    /**
     * Estatísticas de todos os chamados (histórico completo)
     */
    public function getEstatisticasChamadosCompletoAttribute(): array
    {
        $todosChamados = $this->chamados;

        return [
            'total' => $todosChamados->count(),
            'abertos' => $todosChamados->where('status', 'ABERTO')->count(),
            'em_andamento' => $todosChamados->where('status', 'EM_ANDAMENTO')->count(),
            'aguardando_retorno' => $todosChamados->where('status', 'AGUARDANDO_RETORNO')->count(),
            'resolvidos' => $todosChamados->where('status', 'RESOLVIDO')->count(),
        ];
    }

    /**
     * =============================================
     * MÉTODOS DE VERIFICAÇÃO (HELPERS)
     * =============================================
     */

    public function isNotebook(): bool
    {
        return $this->tipo === self::TIPO_NOTEBOOK;
    }

    public function isOutrosEquipamentos(): bool
    {
        return $this->tipo === self::TIPO_OUTROS;
    }

    public function isAtivo(): bool
    {
        return $this->status === self::STATUS_ATIVO;
    }

    public function isInativo(): bool
    {
        return $this->status === self::STATUS_INATIVO;
    }

    public function isManutencao(): bool
    {
        return $this->status === self::STATUS_MANUTENCAO;
    }

    public function hasProprietarioValido(): bool
    {
        if (is_null($this->proprietario_atual_id)) {
            return true;
        }

        $this->loadMissing('proprietarioAtual');

        if ($this->proprietarioAtual) {
            if ($this->isNotebook() && $this->proprietarioAtual->tipo === 'professor') {
                return true;
            }
            if ($this->isOutrosEquipamentos() && $this->proprietarioAtual->tipo === 'estabelecimento') {
                return true;
            }
        }

        return false;
    }

    /**
     * Verifica se o patrimônio tem chamados ativos
     */
    public function hasChamadosAtivos(): bool
    {
        return $this->chamadosAtivos()->exists();
    }

    /**
     * Verifica se o patrimônio tem chamados atuais em aberto
     */
    public function hasChamadosAtuaisAbertos(): bool
    {
        return $this->chamados()
            ->whereIn('status', ['ABERTO', 'EM_ANDAMENTO', 'AGUARDANDO_RETORNO'])
            ->exists();
    }

    /**
     * Verifica se o patrimônio tem algum chamado atual
     */
    public function hasChamadosAtuais(): bool
    {
        return $this->chamados()->where('status', '!=', 'RESOLVIDO')->exists();
    }

    /**
     * =============================================
     * MÉTODOS DE AÇÃO
     * =============================================
     */

    /**
     * Verifica se o patrimônio tem chamados ativos e atualiza status automaticamente
     */
    public function atualizarStatusBaseadoEmChamados(): bool
    {
        // Se o patrimônio está INATIVO, não altera o status
        if ($this->isInativo()) {
            return false;
        }

        $temChamadosAtivos = $this->hasChamadosAtivos();
        $novoStatus = $temChamadosAtivos ? self::STATUS_MANUTENCAO : self::STATUS_ATIVO;

        // Só atualiza se o status for diferente do atual
        if ($this->status !== $novoStatus) {
            $this->update(['status' => $novoStatus]);
            return true;
        }

        return false;
    }

    /**
     * Força o patrimônio para manutenção (independente de chamados)
     */
    public function forcarManutencao(): bool
    {
        if ($this->isInativo()) {
            return false;
        }

        return $this->update(['status' => self::STATUS_MANUTENCAO]);
    }

    /**
     * Libera da manutenção (volta para ativo se não tiver chamados ativos)
     */
    public function liberarManutencao(): bool
    {
        if ($this->isInativo()) {
            return false;
        }

        $novoStatus = $this->hasChamadosAtivos() ? self::STATUS_MANUTENCAO : self::STATUS_ATIVO;
        return $this->update(['status' => $novoStatus]);
    }

    /**
     * Obtém o último chamado atual do patrimônio
     */
    public function ultimoChamadoAtual()
    {
        return $this->chamados()
            ->orderBy('data_abertura', 'desc')
            ->first();
    }

    /**
     * Obtém todos os chamados atuais ordenados por data de abertura
     */
    public function chamadosAtuaisOrdenados()
    {
        return $this->chamados()
            ->where('status', '!=', 'RESOLVIDO')
            ->orderBy('data_abertura', 'desc')
            ->get();
    }

    /**
     * Obtém todos os chamados ativos ordenados
     */
    public function chamadosAtivosOrdenados()
    {
        return $this->chamadosAtivos()
            ->orderBy('data_abertura', 'desc')
            ->get();
    }

    /**
     * Associa um chamado ao patrimônio e atualiza status
     */
    public function associarChamado(Chamado $chamado)
    {
        // Atualiza diretamente o patrimônio no chamado
        $chamado->update(['patrimonio_numero' => $this->numero]);

        // Atualiza o status do patrimônio baseado nos chamados
        $this->atualizarStatusBaseadoEmChamados();

        return $chamado;
    }

    /**
     * Remove associação de um chamado do patrimônio e atualiza status
     */
    public function removerChamado(Chamado $chamado)
    {
        $result = $chamado->update(['patrimonio_numero' => null]);

        // Atualiza o status do patrimônio baseado nos chamados
        if ($result) {
            $this->atualizarStatusBaseadoEmChamados();
        }

        return $result;
    }

    /**
     * Obtém o histórico completo de chamados com paginação
     */
    public function historicoChamadosPaginated($perPage = 15)
    {
        return $this->chamados()
            ->with('proprietario')
            ->orderBy('data_abertura', 'desc')
            ->paginate($perPage);
    }

    /**
     * Obtém estatísticas resumidas para dashboard
     */
    public function getEstatisticasResumidasAttribute(): array
    {
        $chamadosAbertos = $this->chamados()->where('status', '!=', 'RESOLVIDO')->get();

        return [
            'chamados_atuais' => $chamadosAbertos->count(),
            'chamados_abertos' => $chamadosAbertos->whereIn('status', ['ABERTO', 'EM_ANDAMENTO'])->count(),
            'ultimo_chamado' => $this->ultimoChamadoAtual(),
            'tem_chamados_abertos' => $this->hasChamadosAtuaisAbertos(),
            'esta_em_manutencao_automatica' => $this->esta_em_manutencao_automatica,
        ];
    }

    /**
     * Método para obter chamados atuais (para compatibilidade com o controller)
     */
    public function getChamadosAtuais()
    {
        return $this->chamados()->where('status', '!=', 'RESOLVIDO')->get();
    }

    /**
     * Método para obter histórico completo de chamados (para compatibilidade com o controller)
     */
    public function getHistoricoChamados()
    {
        return $this->chamados()->get();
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
        static::saving(function ($patrimonio) {
            if (!$patrimonio->exists) {
                $existente = self::where('numero', $patrimonio->numero)->exists();
                if ($existente) {
                    throw new \Exception("Já existe um patrimônio com o número {$patrimonio->numero}");
                }
            }

            if ($patrimonio->proprietario_atual_id && !$patrimonio->hasProprietarioValido()) {
                $tipoEsperado = $patrimonio->isNotebook() ? 'professor' : 'estabelecimento';
                throw new \Exception("O proprietário deve ser do tipo '{$tipoEsperado}' para este tipo de patrimônio.");
            }
        });

        // Após criar o patrimônio
        static::created(function ($patrimonio) {
            // Cria histórico do proprietário atual
            if ($patrimonio->proprietario_atual_id) {
                PatrimonioProprietario::create([
                    'patrimonio_numero' => $patrimonio->numero,
                    'proprietario_id' => $patrimonio->proprietario_atual_id,
                    'data_inicio' => now()->format('Y-m-d'),
                    'tipo_vinculo' => 'ATUAL'
                ]);
            }

            // Cria histórico do local atual
            if ($patrimonio->local_atual_id) {
                $patrimonio->historicoLocais()->create([
                    'local_id' => $patrimonio->local_atual_id,
                    'data_inicio' => now()->format('Y-m-d'),
                ]);
            }
        });

        // Após atualizar o patrimônio
        static::updated(function ($patrimonio) {
            $originalProprietario = $patrimonio->getOriginal('proprietario_atual_id');
            $originalLocal = $patrimonio->getOriginal('local_atual_id');

            // Atualização do proprietário
            if ($originalProprietario != $patrimonio->proprietario_atual_id) {
                // Finalizar o vínculo anterior se existia
                if ($originalProprietario) {
                    PatrimonioProprietario::where('patrimonio_numero', $patrimonio->numero)
                        ->where('proprietario_id', $originalProprietario)
                        ->whereNull('data_fim')
                        ->update([
                            'data_fim' => now()->format('Y-m-d'),
                            'tipo_vinculo' => 'HISTORICO'
                        ]);
                }

                // Cria novo vínculo
                if ($patrimonio->proprietario_atual_id) {
                    PatrimonioProprietario::create([
                        'patrimonio_numero' => $patrimonio->numero,
                        'proprietario_id' => $patrimonio->proprietario_atual_id,
                        'data_inicio' => now()->format('Y-m-d'),
                        'tipo_vinculo' => 'ATUAL'
                    ]);
                }
            }

            // Atualização do local
            if ($originalLocal != $patrimonio->local_atual_id) {
                if ($originalLocal) {
                    $patrimonio->historicoLocais()
                        ->where('local_id', $originalLocal)
                        ->whereNull('data_fim')
                        ->update(['data_fim' => now()->format('Y-m-d')]);
                }

                if ($patrimonio->local_atual_id) {
                    $patrimonio->historicoLocais()->create([
                        'local_id' => $patrimonio->local_atual_id,
                        'data_inicio' => now()->format('Y-m-d'),
                    ]);
                }
            }
        });

        // Antes de deletar o patrimônio
        static::deleting(function ($patrimonio) {
            // Remove o patrimônio dos chamados
            Chamado::where('patrimonio_numero', $patrimonio->numero)->update(['patrimonio_numero' => null]);
        });
    }
}