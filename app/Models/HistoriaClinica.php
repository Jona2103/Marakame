<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriaClinica extends Model
{
    protected $table = 'historias_clinicas';

    protected $fillable = [
        'patient_id',
        'admission_id',
        'medico_id',
        'cedula_profesional',
        'fecha',
        'religion',
        'historia_consumo',
        'ant_alergias',
        'ant_medicos',
        'ant_quirurgicos',
        'ant_transfusiones',
        'ant_sexuales',
        'ant_suicidas',
        'ant_familiares',
        'int_cabeza',
        'int_cardiorespiratorio',
        'int_gastrointestinal',
        'int_genitourinario',
        'int_neuropsiquiatrico',
        'exp_ta_sistolica',
        'exp_ta_diastolica',
        'exp_frecuencia_cardiaca',
        'exp_frecuencia_respiratoria',
        'exp_temperatura',
        'exp_peso',
        'exp_talla',
        'exp_cabeza',
        'exp_cuello',
        'exp_torax',
        'exp_abdomen',
        'exp_extremidades',
        'examen_mental',
        'diagnosticos',
        'recomendaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha'         => 'datetime',
            'exp_temperatura' => 'decimal:1',
            'exp_peso'      => 'decimal:1',
            'exp_talla'     => 'decimal:2',
        ];
    }

    // ── Accessors ─────────────────────────────────────────────

    public function getTensionArterialAttribute(): ?string
    {
        if ($this->exp_ta_sistolica && $this->exp_ta_diastolica) {
            return "{$this->exp_ta_sistolica}/{$this->exp_ta_diastolica} mmHg";
        }
        return null;
    }

    public function getAntFamiliaresArrayAttribute(): array
    {
        return json_decode($this->ant_familiares ?? '{}', true) ?? [];
    }

    public function getExamenMentalArrayAttribute(): array
    {
        return json_decode($this->examen_mental ?? '{}', true) ?? [];
    }

    public function getDiagnosticosArrayAttribute(): array
    {
        return json_decode($this->diagnosticos ?? '[]', true) ?? [];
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
}
