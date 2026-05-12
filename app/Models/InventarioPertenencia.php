<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarioPertenencia extends Model
{
    protected $table = 'inventario_pertenencias';

    protected $fillable = [
        'expediente_id', 'personal_id', 'fecha',
        'ropa', 'calzado', 'higiene',
        'paciente_nombre', 'terapeuta_nombre', 'observaciones',
    ];

    protected $casts = [
        'ropa'    => 'array',
        'calzado' => 'array',
        'higiene' => 'array',
        'fecha'   => 'date',
    ];
}
