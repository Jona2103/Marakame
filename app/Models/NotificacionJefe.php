<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificacionJefe extends Model
{
    protected $table = 'notificaciones_jefe';

    protected $fillable = [
        'tipo', 'titulo', 'descripcion', 'para_rol',
        'solicitado_por', 'referencia_id', 'estatus',
        'atendido_por', 'atendido_en', 'leido_por_solicitante',
    ];

    protected function casts(): array
    {
        return ['atendido_en' => 'datetime'];
    }

    public function solicitadoPor()
    {
        return $this->belongsTo(User::class, 'solicitado_por', 'id_usuario');
    }

    public function atendidoPor()
    {
        return $this->belongsTo(User::class, 'atendido_por', 'id_usuario');
    }
}