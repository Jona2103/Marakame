<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriaClinica extends Model
{
    protected $table = 'historias_clinicas';

    protected $fillable = [
        'patient_id','admission_id','medico_id','cedula_profesional','fecha',
        // S1
        'padecimiento_actual',
        // S2.1
        'ant_familiares',
        // S2.2
        'ant_personales',
        // S2.4
        'ant_alto_riesgo',
        // S2.5
        'psicobiografia',
        // Interrogatorio
        'int_sistemas',
        // Exploración física
        'exp_ta_sistolica','exp_ta_diastolica','exp_frecuencia_cardiaca',
        'exp_frecuencia_respiratoria','exp_temperatura','exp_peso','exp_talla',
        'exp_peso_ideal','exp_saturacion',
        'exp_cabeza','exp_torax','exp_abdomen','exp_genitales',
        'exp_columna','exp_extremidades','exp_neurologica','exp_laboratorio',
        // S6
        'terapeuticas_previas',
        // S7
        'examen_mental',
        // S8
        'diagnosticos','dx_observaciones','pronostico_vida','pronostico_funcion',
        // S9
        'tratamiento_sugerido',
    ];

    protected function casts(): array
    {
        return [
            'fecha'           => 'datetime',
            'exp_temperatura' => 'decimal:1',
            'exp_peso'        => 'decimal:1',
            'exp_peso_ideal'  => 'decimal:1',
            'exp_talla'       => 'decimal:2',
            'exp_saturacion'  => 'decimal:2',
        ];
    }

    public function getTensionArterialAttribute(): ?string
    {
        if ($this->exp_ta_sistolica && $this->exp_ta_diastolica) {
            return "{$this->exp_ta_sistolica}/{$this->exp_ta_diastolica} mmHg";
        }
        return null;
    }

    public function getPadecimientoActualArrayAttribute(): array
    {
        return json_decode($this->padecimiento_actual ?? '{}', true) ?? [];
    }

    public function getAntFamiliaresArrayAttribute(): array
    {
        return json_decode($this->ant_familiares ?? '{}', true) ?? [];
    }

    public function getAntPersonalesArrayAttribute(): array
    {
        return json_decode($this->ant_personales ?? '{}', true) ?? [];
    }

    public function getPsicobiografiaArrayAttribute(): array
    {
        return json_decode($this->psicobiografia ?? '{}', true) ?? [];
    }

    public function getExpNeurologicaArrayAttribute(): array
    {
        return json_decode($this->exp_neurologica ?? '{}', true) ?? [];
    }

    public function getTerapeuticasPreviasArrayAttribute(): array
    {
        return json_decode($this->terapeuticas_previas ?? '{}', true) ?? [];
    }

    public function getExamenMentalArrayAttribute(): array
    {
        return json_decode($this->examen_mental ?? '{}', true) ?? [];
    }

    public function getDiagnosticosArrayAttribute(): array
    {
        return json_decode($this->diagnosticos ?? '[]', true) ?? [];
    }

    public function getTratamientoSugeridoArrayAttribute(): array
    {
        return json_decode($this->tratamiento_sugerido ?? '{}', true) ?? [];
    }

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
}
