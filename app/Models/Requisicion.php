<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Requisicion extends Model
{
    use SoftDeletes;

    protected $table = 'requisiciones';

    protected $fillable = [
        'folio_requisicion', 'fecha_solicitud', 'fecha_necesaria', 'area_solicitante',
        'numero_consecutivo', 'justificacion', 'total_estimado',
        'origen_clinico_type', 'origen_clinico_id',
        'aprobacion_jefe_area',    'jefe_area_usuario_id',    'jefe_area_aprobado_en',
        'aprobacion_administracion','administracion_usuario_id','administracion_aprobado_en',
        'aprobacion_jefa_adm',     'jefa_adm_usuario_id',     'jefa_adm_aprobado_en',
        'aprobacion_direccion',    'direccion_usuario_id',    'direccion_aprobado_en',
        'estatus', 'motivo_rechazo', 'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_solicitud'            => 'date',
            'fecha_necesaria'            => 'date',
            'total_estimado'             => 'decimal:2',
            'aprobacion_jefe_area'       => 'boolean',
            'aprobacion_administracion'  => 'boolean',
            'aprobacion_jefa_adm'        => 'boolean',
            'aprobacion_direccion'       => 'boolean',
            'jefe_area_aprobado_en'      => 'datetime',
            'administracion_aprobado_en' => 'datetime',
            'jefa_adm_aprobado_en'       => 'datetime',
            'direccion_aprobado_en'      => 'datetime',
        ];
    }

    public function origenClinico()
    {
        return $this->morphTo('origen_clinico');
    }

    public function articulos()
    {
        return $this->hasMany(ArticuloRequisicion::class, 'requisicion_id');
    }

    public function jefeArea()
    {
        return $this->belongsTo(User::class, 'jefe_area_usuario_id');
    }

    public function administracion()
    {
        return $this->belongsTo(User::class, 'administracion_usuario_id');
    }

    public function jefaAdm()
    {
        return $this->belongsTo(User::class, 'jefa_adm_usuario_id');
    }

    public function direccion()
    {
        return $this->belongsTo(User::class, 'direccion_usuario_id');
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function ordenesCompra()
    {
        return $this->hasMany(OrdenCompra::class, 'requisicion_id');
    }

    public function canBeApproved(string $nivel): bool
    {
        return match ($nivel) {
            'jefe_area'      => $this->estatus === 'pendiente_jefe',
            'administracion' => $this->estatus === 'pendiente_administracion',
            'jefa_adm'       => $this->estatus === 'pendiente_jefa_adm',
            'direccion'      => $this->estatus === 'pendiente_direccion',
            default          => false,
        };
    }

    public function scopeAprobada($query)
    {
        return $query->where('estatus', 'aprobada');
    }

    public function scopePendiente($query)
    {
        return $query->whereIn('estatus', [
            'pendiente_jefe', 'pendiente_administracion',
            'pendiente_jefa_adm', 'pendiente_direccion',
        ]);
    }
}
