<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoValoracion extends Model
{
    protected $table = 'seguimientos_valoracion';

    protected $fillable = [
        'valoracion_id',
        'medico_id',
        'fecha',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
        ];
    }

    public function valoracion()
    {
        return $this->belongsTo(ValoracionMedica::class, 'valoracion_id');
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id');
    }
}
