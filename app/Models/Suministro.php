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

    const CATEGORIAS_NO_MEDICAS = [
        'Papelería',
        'Artículos de Aseo',
        'Alimentos',
        'Ferretería',
        'Mobiliario',
        'Electrónica',
        'Otros',
    ];

    private static array $PREFIJOS_CLAVE = [
        'Insumos Médicos'   => 'MED',
        'Papelería'         => 'PAP',
        'Artículos de Aseo' => 'ASE',
        'Alimentos'         => 'ALI',
        'Ferretería'        => 'FER',
        'Mobiliario'        => 'MOB',
        'Electrónica'       => 'ELE',
        'Otros'             => 'OTR',
    ];

    public static function generarClave(string $categoria): string
    {
        $prefix = self::$PREFIJOS_CLAVE[$categoria] ?? 'OTR';
        $last   = static::where('clave', 'like', "{$prefix}-%")
            ->orderByDesc('clave')
            ->value('clave');
        $num = ($last && preg_match('/(\d+)$/', $last, $m)) ? (int)$m[1] + 1 : 1;
        do {
            $clave = sprintf('%s-%03d', $prefix, $num++);
        } while (static::where('clave', $clave)->exists());
        return $clave;
    }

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
