<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Escola extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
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
     * Get the turmas for the escola.
     */
    public function turmas(): HasMany
    {
        return $this->hasMany(Turma::class);
    }

    /**
     * Get the turmas count for the escola.
     */
    public function getTurmasCountAttribute()
    {
        return $this->turmas()->count();
    }

    /**
     * Get the alunos count through turmas.
     */
    public function getAlunosCountAttribute()
    {
        return $this->turmas()->withCount('alunos')->get()->sum('alunos_count');
    }

    /**
     * Scope a query to order by name.
     */
    public function scopeOrderByName($query)
    {
        return $query->orderBy('nome');
    }

    /**
     * Scope a query to include turmas count.
     */
    public function scopeWithTurmasCount($query)
    {
        return $query->withCount('turmas');
    }

    /**
     * Scope a query to include turmas relationship.
     */
    public function scopeWithTurmas($query)
    {
        return $query->with('turmas');
    }
}