<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActividadCalendario extends Model
{
    protected $table = 'actividades_calendario';

    protected $fillable = [
        'tipo_evento', 'tipo_sesion', 'dia_semana', 'fecha',
        'hora_inicio', 'hora_fin', 'titulo', 'descripcion',
        'color', 'creado_por', 'activo', 'estatus',
        'expediente_id', 'terapeutas_ids', 'paciente_nombre',
    ];

    protected function casts(): array
    {
        return [
            'fecha'          => 'date',
            'activo'         => 'boolean',
            'dia_semana'     => 'integer',
            'terapeutas_ids' => 'array',
        ];
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por', 'id_usuario');
    }
}