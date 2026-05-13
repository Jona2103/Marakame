<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Suministro extends Model
{
    const CATEGORIAS_MEDICAS = [
        'Insumos Médicos',
        // Futuros: 'Medicamentos', 'Material de Curación', 'Reactivos'
    ];

    const CATEGORIAS = [
        'Insumos Médicos',
        'Papelería',
        'Artículos de Aseo',
        'Alimentos',
        'Ferretería',
        'Mobiliario',
        'Electrónica',
        'Otros',
    ];

    protected $table = 'suministros';

    protected $fillable = [
        'clave', 'nombre', 'descripcion', 'categoria', 'unidad',
        'precio_referencia', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo'            => 'boolean',
            'precio_referencia' => 'decimal:2',
        ];
    }

    public function proveedores(): BelongsToMany
    {
        return $this->belongsToMany(Proveedor::class, 'proveedor_suministro')
                    ->withPivot('precio')
                    ->withTimestamps();
    }

    public function articulosRequisicion()
    {
        return $this->hasMany(ArticuloRequisicion::class, 'suministro_id');
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeCategoria($query, string $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function scopeCategoriasMedicas($query)
    {
        return $query->whereIn('categoria', self::CATEGORIAS_MEDICAS);
    }

    public function scopeCategoriasNoMedicas($query)
    {
        return $query->whereNotIn('categoria', self::CATEGORIAS_MEDICAS);
    }
}
