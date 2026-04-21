<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransferenciaBancaria extends Model
{
    use SoftDeletes;

    protected $table = 'transferencias_bancarias';

    protected $fillable = [
        'folio_transferencia', 'recepcion_almacen_id', 'orden_compra_id', 'requisicion_id',
        'cuenta_ordenante', 'razon_social_beneficiario', 'cuenta_beneficiario',
        'clabe_beneficiario', 'rfc_beneficiario', 'moneda',
        'monto_transferencia', 'monto_iva', 'fecha_transferencia',
        'referencia', 'concepto_pago', 'monto_comision',
        'factura_validada', 'cumple_fiscal',
        'clave_rastreo_banco', 'confirmacion_banco', 'estatus',
        'validado_por', 'autorizado_por', 'transferido_en', 'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_transferencia'  => 'date',
            'monto_transferencia'  => 'decimal:2',
            'monto_iva'            => 'decimal:2',
            'monto_comision'       => 'decimal:2',
            'factura_validada'     => 'boolean',
            'cumple_fiscal'        => 'boolean',
            'transferido_en'       => 'datetime',
        ];
    }

    public function recepcionAlmacen()
    {
        return $this->belongsTo(RecepcionAlmacen::class, 'recepcion_almacen_id');
    }

    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    public function requisicion()
    {
        return $this->belongsTo(Requisicion::class, 'requisicion_id');
    }

    public function validadoPor()
    {
        return $this->belongsTo(User::class, 'validado_por');
    }

    public function autorizadoPor()
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function expedienteCompleto(): bool
    {
        $recepcion = $this->recepcionAlmacen;
        if (!$recepcion || $recepcion->estatus !== 'aceptada') return false;
        if (!$recepcion->ordenCompra || $recepcion->ordenCompra->estatus !== 'autorizada') return false;
        if (!$recepcion->ordenCompra->requisicion || $recepcion->ordenCompra->requisicion->estatus !== 'aprobada') return false;
        return $this->factura_validada && $this->cumple_fiscal;
    }

    public function scopePendiente($query)
    {
        return $query->where('estatus', 'pendiente_validacion');
    }
}
