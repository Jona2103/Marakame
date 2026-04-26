<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaEvolucion extends Model
{
    protected $table = 'notas_evolucion';

    protected $fillable = [
        'patient_id',
        'admission_id',
        'medico_id',
        'cedula_profesional',
        'fecha',
        'hora',
        'no_sesion',
        'frecuencia_cardiaca',
        'frecuencia_respiratoria',
        'temperatura',
        'ta_sistolica',
        'ta_diastolica',
        'peso',
        'talla',
        'evolucion_cuadro',
        'exploracion_fisica',
        'estudios_auxiliares',
        'diagnostico',
        'pronostico',
        'tratamiento_indicaciones',
        'observaciones',
        'proxima_sesion',
    ];

    protected function casts(): array
    {
        return [
            'fecha'         => 'date',
            'proxima_sesion'=> 'date',
            'temperatura'   => 'decimal:1',
            'peso'          => 'decimal:1',
            'talla'         => 'decimal:2',
        ];
    }

    // ── Accessors ─────────────────────────────────────────────

    public function getTensionArterialAttribute(): ?string
    {
        if ($this->ta_sistolica && $this->ta_diastolica) {
            return "{$this->ta_sistolica}/{$this->ta_diastolica}";
        }
        return null;
    }

    // ── Relationships ──────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id', 'id_usuario');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeForPatient($query, int $patientId)
    {
        return $query->where('patient_id', $patientId);
    }
}
