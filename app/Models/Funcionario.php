<?php

namespace App\Models;

use Database\Factories\FuncionarioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Funcionario extends Model
{
    /** @use HasFactory<FuncionarioFactory> */
    use HasFactory;

    protected $fillable = ['nome', 'email', 'senha', 'cargo', 'foto_path'];

    protected $hidden = ['senha', 'foto_path'];

    protected $appends = ['foto_url'];

    public function emprestimos(): HasMany
    {
        return $this->hasMany(Emprestimo::class, 'funcionario_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto_path ? route('funcionarios.photo', $this) : null;
    }
}
