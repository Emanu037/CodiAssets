<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    use HasFactory;

    /**
     * Nome da tabela associada ao modelo.
     *
     * @var string
     */
    protected $table = 'alunos';

    /**
     * Chave primária personalizada.
     *
     * @var string
     */
    protected $primaryKey = 'cgm';

    /**
     * Tipo da chave primária.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indica se a chave primária é auto-incrementante.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * Atributos que podem ser preenchidos em massa.
     *
     * @var array
     */
    protected $fillable = [
        'cgm',
        'turma_id',
        'nome',
    ];

    /**
     * Atributos que devem ser convertidos para tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento com a turma.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function turma()
    {
        return $this->belongsTo(Turma::class, 'turma_id');
    }

    /**
     * Escopo para buscar alunos por turma.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $turmaId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorTurma($query, $turmaId)
    {
        return $query->where('turma_id', $turmaId);
    }

    /**
     * Escopo para buscar alunos por nome.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $nome
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorNome($query, $nome)
    {
        return $query->where('nome', 'like', "%{$nome}%");
    }

    /**
     * Escopo para buscar alunos por CGM.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $cgm
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorCgm($query, $cgm)
    {
        return $query->where('cgm', 'like', "%{$cgm}%");
    }

    /**
     * Método de acesso para formatação personalizada do CGM.
     *
     * @return string
     */
    public function getCgmFormatadoAttribute()
    {
        return "CGM: {$this->cgm}";
    }

    /**
     * Método de acesso para nome completo.
     *
     * @return string
     */
    public function getNomeCompletoAttribute()
    {
        return strtoupper($this->nome);
    }
}