<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedor extends Model
{
    use SoftDeletes;

    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'nombre_comercial',
        'rfc',
        'telefono',
        'email',
        'direccion',
        'ciudad',
        'estado',
        'cp',
        'contacto_nombre',
        'contacto_telefono',
        'banco',
        'clabe',
        'cuenta_bancaria',
        'activo',
        'notas',
        'creado_por',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function suministros(): BelongsToMany
    {
        return $this->belongsToMany(Suministro::class, 'proveedor_suministro')
                    ->withPivot('precio')
                    ->withTimestamps()
                    ->orderBy('categoria')
                    ->orderBy('nombre');
    }
}
