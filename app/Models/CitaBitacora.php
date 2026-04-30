<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitaBitacora extends Model
{
    protected $table      = 'cita_bitacora';
    public $timestamps    = false;
    public $incrementing  = true;

    protected $fillable = [
        'id_cita',
        'id_user',
        'accion',
        'notas',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function cita()
    {
        return $this->belongsTo(Cita::class, 'id_cita', 'id_cita');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_usuario');
    }
}
