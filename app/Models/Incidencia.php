<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incidencia extends Model
{
    protected $table = 'incidencias';

    protected $fillable = [
        'personal_id',
        'tipo',
        'fecha',
        'descripcion',
        'registrado_por',
        'justificada',
        'justificada_en',
        'justificada_por',
    ];

    protected $casts = [
        'fecha'          => 'date',
        'justificada'    => 'boolean',
        'justificada_en' => 'datetime',
    ];

    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class, 'personal_id', 'id');
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por', 'id_usuario');
    }

    public function justificadaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'justificada_por', 'id_usuario');
    }
}
