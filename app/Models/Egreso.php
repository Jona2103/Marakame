<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Egreso extends Model
{
    protected $fillable = [
        'patient_id',
        'admission_id',
        'fecha_egreso',
        'tipo_egreso',
        'motivo',
        'recomendaciones',
        'destino_transferencia',
        'responsable_familiar',
        'relacion_responsable',
        'telefono_responsable',
        'egresado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_egreso' => 'date',
        ];
    }

    public static array $tiposEgreso = [
        'alta_medica' => 'Alta Médica',
        'alta_voluntaria' => 'Alta Voluntaria',
        'transferencia' => 'Transferencia',
        'defuncion' => 'Defunción',
        'desercion' => 'Deserción',
        'fuga' => 'Fuga',
    ];

    public function getTipoLabelAttribute(): string
    {
        return self::$tiposEgreso[$this->tipo_egreso] ?? $this->tipo_egreso;
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    public function egresadoPor()
    {
        return $this->belongsTo(User::class, 'egresado_por', 'id_usuario');
    }

    public function scopeRecientes($query, int $dias = 30)
    {
        return $query->where('fecha_egreso', '>=', now()->subDays($dias));
    }
}
