<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvisoIngreso extends Model
{
    protected $table = 'avisos_ingreso';

    protected $fillable = [
        'tipo', 'aspirante_id', 'id_llamada', 'nombre_paciente',
        'para_rol', 'para_usuario_id', 'estatus',
        'creado_por', 'atendido_por', 'atendido_en',
    ];

    protected function casts(): array
    {
        return ['atendido_en' => 'datetime'];
    }
}
