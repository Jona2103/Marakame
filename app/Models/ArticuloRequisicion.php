<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticuloRequisicion extends Model
{
    protected $table = 'articulos_requisicion';

    protected $fillable = [
        'requisicion_id', 'suministro_id', 'nombre_producto', 'descripcion', 'unidad',
        'cantidad_solicitada', 'cantidad_aprobada', 'precio_unitario',
    ];

    protected function casts(): array
    {
        return ['precio_unitario' => 'decimal:2'];
    }

    public function getSubtotalAttribute(): ?string
    {
        if ($this->precio_unitario === null) {
            return null;
        }
        return number_format((float) $this->precio_unitario * (int) $this->cantidad_solicitada, 2, '.', '');
    }

    public function requisicion()
    {
        return $this->belongsTo(Requisicion::class, 'requisicion_id');
    }

    public function suministro()
    {
        return $this->belongsTo(Suministro::class, 'suministro_id');
    }
}
