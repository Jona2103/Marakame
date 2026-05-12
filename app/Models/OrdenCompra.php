<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrdenCompra extends Model
{
    use SoftDeletes;

    protected $table = 'ordenes_compra';

    protected $fillable = [
        'folio_orden', 'requisicion_id', 'proveedor_id', 'proveedor_nombre', 'proveedor_rfc',
        'proveedores_extra',
        'fecha_orden', 'es_compra_mayor', 'justificacion', 'monto_total',
        'estatus', 'autorizado_por', 'autorizado_en', 'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_orden'       => 'date',
            'es_compra_mayor'   => 'boolean',
            'monto_total'       => 'decimal:2',
            'autorizado_en'     => 'datetime',
            'proveedores_extra' => 'array',
        ];
    }

    public function requisicion()
    {
        return $this->belongsTo(Requisicion::class, 'requisicion_id');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function articulos()
    {
        return $this->hasMany(ArticuloOrdenCompra::class, 'orden_compra_id');
    }

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class, 'orden_compra_id');
    }

    public function cotizacionSeleccionada()
    {
        return $this->hasOne(Cotizacion::class, 'orden_compra_id')->where('es_seleccionada', true);
    }

    public function autorizadoPor()
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function recepcionesAlmacen()
    {
        return $this->hasMany(RecepcionAlmacen::class, 'orden_compra_id');
    }

    public function hasRequiredQuotations(): bool
    {
        return !$this->es_compra_mayor || $this->cotizaciones()->count() >= 3;
    }

    public function scopeAutorizada($query)
    {
        return $query->where('estatus', 'autorizada');
    }
}
