<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferenciaProducto extends Model
{
    protected $table = 'transferencias_productos';

    protected $fillable = [
        'folio', 'inventario_id', 'area_origen', 'area_destino',
        'cantidad', 'motivo', 'estatus', 'solicitado_por',
        'atendido_por', 'notas_respuesta',
    ];

    public function inventario()
    {
        return $this->belongsTo(Inventario::class, 'inventario_id');
    }

    public function solicitadoPor()
    {
        return $this->belongsTo(User::class, 'solicitado_por');
    }

    public function atendidoPor()
    {
        return $this->belongsTo(User::class, 'atendido_por');
    }

    public function scopePendiente($query)
    {
        return $query->where('estatus', 'pendiente');
    }
}
