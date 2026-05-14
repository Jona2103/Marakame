<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticuloOrdenCompra extends Model
{
    protected $table = 'articulos_orden_compra';

    protected $fillable = [
        'orden_compra_id', 'articulo_requisicion_id',
        'proveedor_id', 'proveedor_nombre', 'proveedor_rfc',
        'nombre', 'descripcion', 'unidad', 'cantidad', 'precio_unitario', 'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'precio_unitario' => 'decimal:2',
            'subtotal'        => 'decimal:2',
        ];
    }

    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    public function articuloRequisicion()
    {
        return $this->belongsTo(ArticuloRequisicion::class, 'articulo_requisicion_id');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }
}
