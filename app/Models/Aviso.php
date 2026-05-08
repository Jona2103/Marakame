<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Aviso extends Model
{
    protected $table      = 'avisos';
    protected $primaryKey = 'id_aviso';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'id_aviso', 'id_aspirante', 'id_llamada', 'id_cita',
        'fecha_hora_cita', 'tipo', 'status', 'notas',
        'id_user_creado', 'id_user_resuelto', 'resuelto_en',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora_cita' => 'datetime',
            'resuelto_en'     => 'datetime',
        ];
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'id_user_creado', 'id');
    }

    public function resueltoPor()
    {
        return $this->belongsTo(User::class, 'id_user_resuelto', 'id');
    }

    /**
     * Crea un aviso solo si no hay uno activo del mismo tipo para el aspirante.
     */
    public static function crearSiNoActivo(
        string $tipo,
        string $idAspirante,
        ?string $idLlamada,
        ?string $idCita = null,
        mixed $fechaHoraCita = null
    ): void {
        $activo = static::where('id_aspirante', $idAspirante)
            ->whereIn('status', ['pendiente', 'en_espera'])
            ->where('tipo', $tipo)
            ->exists();

        if ($activo) return;

        static::create([
            'id_aviso'        => (string) Str::uuid(),
            'id_aspirante'    => $idAspirante,
            'id_llamada'      => $idLlamada,
            'id_cita'         => $idCita,
            'fecha_hora_cita' => $fechaHoraCita,
            'tipo'            => $tipo,
            'status'          => 'pendiente',
            'id_user_creado'  => Auth::id(),
        ]);
    }
}
