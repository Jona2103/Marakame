<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas';
    protected $primaryKey = 'id_cita';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_cita',
        'nombre_de',
        'motivo',
        'tipo',
        'id_paciente',
        'fecha_hora',
        'hora_fin',
        'status',
        'id_profesional',
        'sala',
        'unidad',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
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
        return $this->belongsTo(Personal::class, 'id_paciente', 'id_paciente');
    }

    public function profesional()
    {
        return $this->belongsTo(User::class, 'id_profesional');
    }

    public function estatus()
    {
        return $this->belongsTo(CitaStatus::class, 'status');
    }

    public function getFechaAttribute(): string
    {
        return $this->fecha_hora?->toDateString() ?? '';
    }

    public function getHoraInicioAttribute(): string
    {
        return $this->fecha_hora?->format('H:i') ?? '';
    }

    public function getDuracionMinAttribute(): int
    {
        if (!$this->hora_fin || !$this->fecha_hora) {
            return 45;
        }
        [$h, $m] = explode(':', $this->hora_fin);
        $fin = (int)$h * 60 + (int)$m;
        $ini = $this->fecha_hora->hour * 60 + $this->fecha_hora->minute;
        return max(15, $fin - $ini);
    }
}
