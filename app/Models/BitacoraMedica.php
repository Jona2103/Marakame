<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BitacoraMedica extends Model
{
    protected $table = 'bitacora_medica';

    protected $fillable = [
        'patient_id',
        'admission_id',
        'personal_id',
        'fecha',
        'hora',
        'tipo',
        'descripcion',
        'firmado_por',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public static array $tipos = [
        'observacion'  => 'Observación general',
        'nota_medica'  => 'Nota médica',
        'incidencia'   => 'Incidencia',
        'medicacion'   => 'Medicación',
        'procedimiento'=> 'Procedimiento',
        'seguimiento'  => 'Seguimiento',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class, 'admission_id');
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'personal_id', 'id_usuario');
    }
}
