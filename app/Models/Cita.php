<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Cita extends Model
{
    use HasFactory;

    protected $table      = 'citas';
    protected $primaryKey = 'id_cita';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = true;

    protected $fillable = [
        'id_cita',
        'nombre_de',
        'tipo',
        'telefono_aspirante',
        'telefono_aval',
        'id_aspirante',
        'id_paciente',
        'fecha_hora',
        'hora_inicio',
        'hora_fin',
        'status',
        'id_profesional',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'tipo'       => 'array',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id_cita)) {
                $model->id_cita = (string) Str::uuid();
            }
        });
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }

    public function profesional()
    {
        return $this->belongsTo(User::class, 'id_profesional');
    }

    public function estatus()
    {
        return $this->belongsTo(CitaStatus::class, 'status');
    }

    public function bitacora()
    {
        return $this->hasMany(CitaBitacora::class, 'id_cita', 'id_cita')->orderBy('created_at');
    }

    public function getFechaAttribute(): string
    {
        return $this->fecha_hora?->toDateString() ?? '';
    }

    public function getHoraInicioAttribute(): string
    {
        return $this->fecha_hora?->format('H:i') ?? '';
    }

    // Citas always last 2 hours.
    public function getDuracionMinAttribute(): int
    {
        return 120;
    }
}
