<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table      = 'pacientes';
    protected $primaryKey = 'id_paciente';
    public $incrementing  = false;
    protected $keyType    = 'string';

    const UPDATED_AT = null;

    protected $fillable = [
        'id_paciente', 'id_aspirante', 'fecha_de_ingreso',
        'fecha_de_egreso', 'tipo_de_ingreso', 'status',
    ];
}
