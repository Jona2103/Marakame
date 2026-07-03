<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticuloRecepcion extends Model
{
    protected $table = 'articulos_recepcion';

    protected $fillable = [
        'recepcion_almacen_id', 'articulo_orden_compra_id', 'inventario_id',
        'nombre', 'descripcion', 'cantidad_ordenada', 'cantidad_recibida', 'unidad',
        'fecha_caducidad', 'aceptado', 'nota_rechazo',
        'tipo_devolucion', 'devolucion_en',
    ];

    protected function casts(): array
    {
        return [
            'fecha_caducidad' => 'date',
            'aceptado'        => 'boolean',
            'devolucion_en'   => 'datetime',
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

    public function inventario()
    {
        return $this->belongsTo(Inventario::class, 'inventario_id');
    }

    public function estaDevuelto(): bool
    {
        return $this->tipo_devolucion !== null;
    }

    public function caducidadValida(): bool
    {
        if (!$this->fecha_caducidad) {
            return true;
        }
        return $this->fecha_caducidad->gte(now()->addMonths(6));
    }
}
