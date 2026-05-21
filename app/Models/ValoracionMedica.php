<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValoracionMedica extends Model
{
    protected $table = 'valoraciones_medicas';

    protected $fillable = [
        'patient_id',
        'id_aspirante',
        'medico_id',
        'cedula_profesional',
        'fecha_hora',
        'tipo_valoracion',
        'edad',
        'sexo',
        'originario',
        'originario_ciudad',
        'originario_estado',
        'residente',
        'residente_ciudad',
        'residente_estado',
        'escolaridad',
        'ocupacion',
        'estado_civil',
        'motivo_consulta',
        'padecimiento_actual',
        'sintomas_generales',
        'tratamientos_previos',
        'ta_sistolica',
        'ta_diastolica',
        'frecuencia_cardiaca',
        'frecuencia_respiratoria',
        'temperatura',
        'peso',
        'talla',
        'exploracion_fisica',
        'examen_mental',
        'diagnostico',
        'pronostico',
        'tratamiento_sugerido',
        'observaciones',
        'apto',
        'redireccion_clinica',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora'  => 'datetime',
            'temperatura' => 'decimal:1',
            'peso'        => 'decimal:1',
            'talla'       => 'decimal:2',
            'apto'        => 'boolean',
        ];
    }

    // ── Accessors ─────────────────────────────────────────────

    public function getTensionArterialAttribute(): ?string
    {
        if ($this->ta_sistolica && $this->ta_diastolica) {
            return "{$this->ta_sistolica}/{$this->ta_diastolica} mmHg";
        }
        return null;
    }

    public function getExamenMentalArrayAttribute(): array
    {
        return json_decode($this->examen_mental ?? '{}', true) ?? [];
    }

    // ── Relationships ──────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id');
    }

    public function seguimientos()
    {
        return $this->hasMany(SeguimientoValoracion::class, 'valoracion_id')->orderBy('fecha');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeAptos($query)
    {
        return $query->where('apto', true);
    }

    public function scopePendientes($query)
    {
        return $query->whereNull('apto');
    }
}
