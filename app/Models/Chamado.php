<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chamado extends Model
{
    protected $fillable = [
        'titulo', 'descricao', 'categoria_id', 'prioridade', 'status',
        'cliente_id', 'tecnico_id', 'solucao',
    ];

    public const PRIORIDADES = ['baixa', 'media', 'alta', 'critica'];
    public const STATUS = ['aberto', 'em_andamento', 'resolvido', 'encerrado'];

    public const PRIORIDADE_CORES = [
        'baixa'   => 'success',
        'media'   => 'warning',
        'alta'    => 'danger',
        'critica' => 'danger',
    ];

    public const STATUS_CORES = [
        'aberto'       => 'info',
        'em_andamento' => 'warning',
        'resolvido'    => 'success',
        'encerrado'    => 'gray',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tecnico_id');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class)->orderBy('created_at');
    }
}
