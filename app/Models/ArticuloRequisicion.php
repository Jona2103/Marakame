<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticuloRequisicion extends Model
{
    protected $table = 'articulos_requisicion';

    protected $fillable = [
        'requisicion_id', 'suministro_id', 'nombre_producto', 'descripcion', 'unidad',
        'cantidad_solicitada', 'cantidad_aprobada', 'precio_unitario',
        'estatus_articulo', 'rechazado_en_nivel', 'rechazado_por',
        'cantidad_aprobada_jefe', 'cantidad_aprobada_rm',
        'cantidad_aprobada_adm', 'cantidad_aprobada_dir',
    ];

    protected function casts(): array
    {
        return [
            'precio_unitario'        => 'decimal:2',
            'cantidad_solicitada'    => 'integer',
            'cantidad_aprobada'      => 'integer',
            'cantidad_aprobada_jefe' => 'integer',
            'cantidad_aprobada_rm'   => 'integer',
            'cantidad_aprobada_adm'  => 'integer',
            'cantidad_aprobada_dir'  => 'integer',
        ];
    }

    /**
     * Cantidad efectiva que el nivel actual debe evaluar.
     * Retorna la cantidad aprobada por el nivel anterior (cascada descendente),
     * o la cantidad solicitada si nadie ha aprobado aún.
     */
    public function cantidadEfectiva(string $nivel): int
    {
        return match ($nivel) {
            'jefe'               => $this->cantidad_solicitada,
            'recursos_materiales'=> $this->cantidad_aprobada_jefe ?? $this->cantidad_solicitada,
            'administracion'     => $this->cantidad_aprobada_rm ?? $this->cantidad_aprobada_jefe ?? $this->cantidad_solicitada,
            'direccion'          => $this->cantidad_aprobada_adm ?? $this->cantidad_aprobada_rm ?? $this->cantidad_aprobada_jefe ?? $this->cantidad_solicitada,
            default              => $this->cantidad_solicitada,
        };
    }

    /**
     * La última cantidad aprobada por cualquier nivel (para display final).
     */
    public function getCantidadFinalAprobadaAttribute(): ?int
    {
        return $this->cantidad_aprobada_dir
            ?? $this->cantidad_aprobada_adm
            ?? $this->cantidad_aprobada_rm
            ?? $this->cantidad_aprobada_jefe
            ?? $this->cantidad_aprobada;
    }

    public function getSubtotalAttribute(): ?string
    {
        if ($this->precio_unitario === null) {
            return null;
        }
        $qty = $this->cantidad_aprobada ?? $this->cantidad_solicitada;
        return number_format((float) $this->precio_unitario * (int) $qty, 2, '.', '');
    }

    public function requisicion()
    {
        return $this->belongsTo(Requisicion::class, 'requisicion_id');
    }

    public function suministro()
    {
        return $this->belongsTo(Suministro::class, 'suministro_id');
    }

    public function rechazadoPorUsuario()
    {
        return $this->belongsTo(User::class, 'rechazado_por');
    }
}
