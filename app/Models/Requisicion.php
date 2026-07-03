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
        'estatus', 'motivo_rechazo', 'rechazada_en_nivel', 'creado_por',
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

    // ── Mapeo de nivel de rechazo a label legible ────────────────────────────

    public const NIVELES_RECHAZO = [
        'jefe'               => 'Jefe',
        'recursos_materiales'=> 'RM',
        'administracion'     => 'Administración',
        'direccion'          => 'Dirección',
    ];

    /**
     * Map estatus pendiente → nivel de rechazo key.
     */
    public const ESTATUS_A_NIVEL_RECHAZO = [
        'pendiente_jefe'           => 'jefe',
        'pendiente_administracion' => 'recursos_materiales',
        'pendiente_jefa_adm'       => 'administracion',
        'pendiente_direccion'      => 'direccion',
    ];

    /**
     * Label legible del nivel de rechazo.
     */
    public function getLabelRechazoAttribute(): ?string
    {
        if ($this->estatus !== 'rechazada' || ! $this->rechazada_en_nivel) {
            return null;
        }
        return self::NIVELES_RECHAZO[$this->rechazada_en_nivel] ?? $this->rechazada_en_nivel;
    }

    /**
     * Label para el estado mostrado en la tabla.
     * Retorna: "Borrador", "Jefe", "Recursos Materiales", "Administración", "Dirección",
     *          "Aprobada", "Rechazada en {nivel}"
     */
    public function getLabelEstatusAttribute(): string
    {
        return match ($this->estatus) {
            'borrador'                 => 'Borrador',
            'pendiente_jefe'           => 'Jefe',
            'pendiente_administracion' => 'Recursos Materiales',
            'pendiente_jefa_adm'       => 'Administración',
            'pendiente_direccion'      => 'Dirección',
            'aprobada'                 => 'Aprobada',
            'rechazada'                => 'Rechazada' . ($this->label_rechazo ? " en {$this->label_rechazo}" : ''),
            default                    => $this->estatus,
        };
    }

    // ── Relaciones ──────────────────────────────────────────────────────────

    public function origenClinico()
    {
        return $this->morphTo('origen_clinico');
    }

    public function articulos()
    {
        return $this->hasMany(ArticuloRequisicion::class, 'requisicion_id');
    }

    /**
     * Artículos visibles para un nivel de aprobación.
     * Los rechazados por un nivel inferior se ocultan para los niveles superiores.
     */
    public function articulosVisiblesParaNivel(string $nivel)
    {
        $orden = ['jefe' => 1, 'recursos_materiales' => 2, 'administracion' => 3, 'direccion' => 4];
        $miOrden = $orden[$nivel] ?? 99;

        return $this->articulos()
            ->where(function ($q) use ($miOrden, $orden) {
                $q->where('estatus_articulo', '!=', 'rechazado')
                  ->orWhere(function ($q2) use ($miOrden, $orden) {
                      // Show rejected items only if rejected at my level or higher
                      foreach ($orden as $niv => $ord) {
                          if ($ord >= $miOrden) {
                              $q2->orWhere('rechazado_en_nivel', $niv);
                          }
                      }
                  });
            })
            ->get();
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

    // ── Approval helpers ────────────────────────────────────────────────────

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

    // ── Scopes ──────────────────────────────────────────────────────────────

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
