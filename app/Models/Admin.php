<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    // Especifica que a chave primária não é auto-incremento
    protected $primaryKey = 'matricula';
    public $incrementing = false;
    protected $keyType = 'string';

    // Campos que podem ser preenchidos
    protected $fillable = [
        'matricula',
        'nome_completo',
        'senha',
    ];

    // Campos que devem ser escondidos (como a senha)
    protected $hidden = [
        'senha',
    ];

    // Método para Laravel saber qual campo é a senha
    public function getAuthPassword()
    {
        return $this->senha;
    }

}