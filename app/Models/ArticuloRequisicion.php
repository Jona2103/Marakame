<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticuloRequisicion extends Model
{
    protected $table = 'articulos_requisicion';

    protected $fillable = [
        'requisicion_id', 'suministro_id', 'descripcion', 'unidad',
        'cantidad_solicitada', 'cantidad_aprobada',
    ];

    public function requisicion()
    {
        return $this->belongsTo(Requisicion::class, 'requisicion_id');
    }

    public function suministro()
    {
        return $this->belongsTo(Suministro::class, 'suministro_id');
    }
}
