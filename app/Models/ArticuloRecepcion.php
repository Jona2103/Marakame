<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticuloRecepcion extends Model
{
    protected $table = 'articulos_recepcion';

    protected $fillable = [
        'recepcion_almacen_id', 'articulo_orden_compra_id', 'descripcion',
        'cantidad_ordenada', 'cantidad_recibida', 'unidad',
        'fecha_caducidad', 'aceptado', 'nota_rechazo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_caducidad' => 'date',
            'aceptado'        => 'boolean',
        ];
    }

    public function recepcionAlmacen()
    {
        return $this->belongsTo(RecepcionAlmacen::class, 'recepcion_almacen_id');
    }

    public function articuloOrdenCompra()
    {
        return $this->belongsTo(ArticuloOrdenCompra::class, 'articulo_orden_compra_id');
    }

    public function caducidadValida(): bool
    {
        if (!$this->fecha_caducidad) {
            return true;
        }
        return $this->fecha_caducidad->gte(now()->addMonths(6));
    }
}
