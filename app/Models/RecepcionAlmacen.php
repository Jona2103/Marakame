<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecepcionAlmacen extends Model
{
    use SoftDeletes;

    protected $table = 'recepciones_almacen';

    protected $fillable = [
        'folio_recepcion', 'orden_compra_id', 'proveedor_nombre',
        'numero_factura_proveedor', 'monto_factura', 'monto_ajustado',
        'fecha_recepcion', 'fecha_pago_programada', 'recibido_por',
        'coincide_orden_compra', 'motivo_rechazo',
        'folio_contra_recibo', 'contra_recibo_emitido_en', 'estatus',
    ];

    protected function casts(): array
    {
        return [
            'fecha_recepcion'         => 'date',
            'fecha_pago_programada'   => 'date',
            'monto_factura'           => 'decimal:2',
            'monto_ajustado'          => 'decimal:2',
            'coincide_orden_compra'   => 'boolean',
            'contra_recibo_emitido_en'=> 'datetime',
        ];
    }

    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    public function recibidoPor()
    {
        return $this->belongsTo(User::class, 'recibido_por');
    }

    public function articulos()
    {
        return $this->hasMany(ArticuloRecepcion::class, 'recepcion_almacen_id');
    }

    public function transferenciasBancarias()
    {
        return $this->hasMany(TransferenciaBancaria::class, 'recepcion_almacen_id');
    }

    public function isAceptada(): bool
    {
        return $this->estatus === 'aceptada';
    }

    public function scopeAceptada($query)
    {
        return $query->where('estatus', 'aceptada');
    }
}
