<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Turma extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'turmas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'escola_id',
        'nome',
        'nome_professor',
        'matricula_professor',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the escola that owns the turma.
     */
    public function escola(): BelongsTo
    {
        return $this->belongsTo(Escola::class);
    }

    /**
     * Get the alunos for the turma.
     */
    public function alunos(): HasMany
    {
        return $this->hasMany(Aluno::class);
    }

    /**
     * Get the alunos count for the turma.
     */
    public function getAlunosCountAttribute()
    {
        return $this->alunos()->count();
    }

    /**
     * Scope a query to only include turmas from a specific escola.
     */
    public function scopeDaEscola($query, $escolaId)
    {
        return $query->where('escola_id', $escolaId);
    }

    /**
     * Scope a query to order by nome.
     */
    public function scopeOrderByNome($query)
    {
        return $query->orderBy('nome');
    }

    /**
     * Scope a query to include escola relationship.
     */
    public function scopeWithEscola($query)
    {
        return $query->with('escola');
    }

    /**
     * Get the full name of the turma with escola.
     */
    public function getNomeCompletoAttribute()
    {
        return "{$this->nome} - {$this->escola->nome}";
    }

    /**
     * Check if the turma has alunos.
     */
    public function hasAlunos(): bool
    {
        return $this->alunos()->exists();
    }

    /**
     * Boot function for model events.
     */
    protected static function boot()
    {
        parent::boot();
    }
}