<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nomina extends Model
{
    use SoftDeletes;

    protected $table = 'nomina';

    protected $fillable = [
        'folio_nomina', 'archivo_nomina', 'nombre_archivo',
        'tipo_periodo', 'periodo_inicio', 'periodo_fin',
        'anio', 'mes', 'empleado_id', 'codigo_empleado', 'departamento', 'regimen',
        'sueldo_bruto', 'compensacion', 'total_percepciones',
        'total_deducciones', 'impuesto_estatal_2pct', 'isr', 'sueldo_neto',
        'horas_validadas', 'retardos', 'faltas',
        'folio_solicitud_subsidio', 'solicitado_en', 'subsidio_recibido',
        'subsidio_recibido_en', 'monto_subsidio',
        'pago_autorizado', 'autorizado_por', 'empleado_firmo', 'firmado_en',
        'estatus', 'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'periodo_inicio'       => 'date',
            'periodo_fin'          => 'date',
            'sueldo_bruto'         => 'decimal:2',
            'compensacion'         => 'decimal:2',
            'total_percepciones'   => 'decimal:2',
            'total_deducciones'    => 'decimal:2',
            'impuesto_estatal_2pct'=> 'decimal:2',
            'isr'                  => 'decimal:2',
            'sueldo_neto'          => 'decimal:2',
            'monto_subsidio'       => 'decimal:2',
            'horas_validadas'      => 'boolean',
            'subsidio_recibido'    => 'boolean',
            'pago_autorizado'      => 'boolean',
            'empleado_firmo'       => 'boolean',
            'solicitado_en'        => 'datetime',
            'subsidio_recibido_en' => 'datetime',
            'firmado_en'           => 'datetime',
        ];
    }

    public function empleado()
    {
        return $this->belongsTo(User::class, 'empleado_id');
    }

    public function autorizadoPor()
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function getNombreMesAttribute(): string
    {
        $meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        return $meses[$this->mes] ?? '—';
    }

    public function canRequestSubsidy(): bool
    {
        return $this->horas_validadas && $this->estatus === 'horas_validadas';
    }

    public function canAuthorizePayment(): bool
    {
        return $this->subsidio_recibido && $this->estatus === 'subsidio_recibido';
    }

    public function scopePorPeriodo($query, int $anio, int $mes)
    {
        return $query->where('anio', $anio)->where('mes', $mes);
    }
}
