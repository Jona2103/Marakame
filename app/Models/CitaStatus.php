<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitaStatus extends Model
{
    protected $table = 'cita_status';

    public $timestamps = false;

    protected $fillable = ['descripcion'];

    const AGENDADA = 1;

    const TERMINADA = 2;

    const CANCELADA = 3;

    const REPROGRAMADA = 4;

    const NO_ASISTIO = 5;

    const CONFIRMADA = 6;

    const TERMINALES = [self::TERMINADA, self::CANCELADA, self::NO_ASISTIO];

    const TRANSICIONES = [
        self::AGENDADA => [self::CONFIRMADA, self::CANCELADA],
        self::CONFIRMADA => [self::TERMINADA,  self::NO_ASISTIO, self::CANCELADA],
        self::REPROGRAMADA => [self::CONFIRMADA, self::CANCELADA],
    ];

    public static function labelMap(): array
    {
        return [
            self::AGENDADA => 'agendada',
            self::TERMINADA => 'terminada',
            self::CANCELADA => 'cancelada',
            self::REPROGRAMADA => 'reprogramada',
            self::NO_ASISTIO => 'noasistio',
            self::CONFIRMADA => 'confirmada',
        ];
    }
}
