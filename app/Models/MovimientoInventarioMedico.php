<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoInventarioMedico extends Model
{
    protected $table = 'movimientos_inventario_medico';

    protected $fillable = [
        'inventario_medico_id',
        'tipo_movimiento',
        'cantidad',
        'tipo_referencia',
        'referencia_id',
        'notas',
        'creado_por',
    ];

    public function inventarioMedico()
    {
        return $this->belongsTo(InventarioMedico::class, 'inventario_medico_id');
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por', 'id_usuario');
    }
}
