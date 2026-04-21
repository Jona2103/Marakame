<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    protected $table = 'cotizaciones';

    protected $fillable = [
        'orden_compra_id', 'proveedor_nombre', 'proveedor_rfc',
        'monto_total', 'fecha_cotizacion', 'ruta_documento', 'es_seleccionada',
    ];

    protected function casts(): array
    {
        return [
            'fecha_cotizacion' => 'date',
            'monto_total'      => 'decimal:2',
            'es_seleccionada'  => 'boolean',
        ];
    }

    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }
}
