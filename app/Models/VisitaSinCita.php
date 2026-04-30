<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VisitaSinCita extends Model
{
    protected $table     = 'visitas_sin_cita';
    protected $primaryKey = 'id_visita';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'id_visita',
        'tipo',
        'fecha',
        'hora_llegada',
        'hora_salida',
        'nombre',
        'telefono_aspirante',
        'telefono_aval',
        'id_aspirante',
        'nombre_responsable',
        'institucion',
        'num_visitantes',
        'motivo',
        'notas',
        'id_user',
    ];

    protected $casts = [
        'fecha'      => 'date',
        'created_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id_visita)) {
                $model->id_visita = (string) Str::uuid();
            }
        });
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_usuario');
    }
}
