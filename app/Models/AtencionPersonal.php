<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtencionPersonal extends Model
{
    protected $table = 'atenciones_personal';

    protected $fillable = [
        'personal_id',
        'medico_id',
        'fecha',
        'area',
        'ta_sistolica',
        'ta_diastolica',
        'frecuencia_cardiaca',
        'frecuencia_respiratoria',
        'temperatura',
        'alergias',
        'enfermedades_cronicas',
        'cirugias',
        'motivo_atencion',
        'diagnostico',
        'tratamiento',
    ];

    protected function casts(): array
    {
        return [
            'fecha'       => 'datetime',
            'temperatura' => 'decimal:1',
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

    // ── Relationships ──────────────────────────────────────────

    public function personal()
    {
        return $this->belongsTo(User::class, 'personal_id');
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id');
    }
}
