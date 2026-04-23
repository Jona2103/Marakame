<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferenciaMedica extends Model
{
    protected $table = 'referencias_medicas';

    protected $fillable = [
        'patient_id',
        'admission_id',
        'medico_id',
        'cedula_profesional',
        'tipo',
        'es_urgencia',
        'fecha',
        'motivo_envio',
        'diagnostico',
        'establecimiento_nombre',
        'establecimiento_domicilio',
        'nombre_traslado',
        'cargo_traslado',
        'condicion_paciente',
        'indicaciones',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha'       => 'datetime',
            'es_urgencia' => 'boolean',
        ];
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
        return $this->belongsTo(User::class, 'medico_id');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeUrgencias($query)
    {
        return $query->where('es_urgencia', true);
    }

    public function scopeTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }
}
