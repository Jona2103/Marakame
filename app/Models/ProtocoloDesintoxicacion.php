<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProtocoloDesintoxicacion extends Model
{
    protected $table = 'protocolos_desintoxicacion';

    const UNIDADES = [
        'dtox' => 'Desintoxicación (Dtox)',
        'unidad1_hombres' => 'Unidad 1 — Hombres',
        'unidad2_mujeres' => 'Unidad 2 — Mujeres',
    ];

    const ESTADOS = [
        'activo' => 'Activo',
        'completado' => 'Completado',
        'complicado' => 'Complicado',
        'transferido' => 'Transferido',
    ];

    const SUSTANCIAS = [
        'alcohol' => 'Alcohol',
        'cocaina' => 'Cocaína',
        'marihuana' => 'Marihuana',
        'base' => 'Base (pasta base)',
        'extasis' => 'Éxtasis',
        'cristal' => 'Cristal (metanfetamina)',
        'tabaco' => 'Tabaco / Nicotina',
        'bzd' => 'BZD (Benzodiacepinas)',
        'inhalantes' => 'Inhalantes',
        'tca' => 'TCA (Trastorno de conducta alimentaria)',
        'acidos' => 'Ácidos (LSD)',
        'otros' => 'Otros',
    ];

    protected $fillable = [
        'admission_id',
        'patient_id',
        'creado_por',
        'unidad',
        'cama',
        'inicio_detox',
        'fin_detox',
        'estado',
        'sustancias',
        'nicotina_contrato',
        'nicotina_contrato_fecha',
        'observaciones_ingreso',
        'observaciones_egreso',
    ];

    protected function casts(): array
    {
        return [
            'inicio_detox' => 'datetime',
            'fin_detox' => 'datetime',
            'sustancias' => 'array',
            'nicotina_contrato' => 'boolean',
            'nicotina_contrato_fecha' => 'date',
        ];
    }

    // ── Accessors ─────────────────────────────────────────────

    public function getHorasTranscurridasAttribute(): float
    {
        $fin = $this->fin_detox ?? now();

        return round($this->inicio_detox->diffInMinutes($fin) / 60, 1);
    }

    public function getEstaCompletadoAttribute(): bool
    {
        return in_array($this->estado, ['completado', 'complicado', 'transferido']);
    }

    public function getEtiquetaEstadoAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function getSustanciasTextoAttribute(): string
    {
        if (empty($this->sustancias)) {
            return '—';
        }

        return collect($this->sustancias)
            ->map(fn ($k) => self::SUSTANCIAS[$k] ?? $k)
            ->implode(', ');
    }

    // ── Relationships ──────────────────────────────────────────

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function signosVitales()
    {
        return $this->hasMany(VitalSign::class, 'protocolo_detox_id')
            ->orderBy('recorded_at');
    }

    public function medicamentos()
    {
        return $this->hasMany(MedicamentoControlado::class, 'protocolo_detox_id')
            ->orderBy('fecha')->orderBy('hora');
    }

    // ── Scopes ────────────────────────────────────────────────

    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }
}
