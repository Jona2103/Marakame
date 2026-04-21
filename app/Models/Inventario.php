<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventario extends Model
{
    use SoftDeletes;

    protected $table = 'inventario';

    protected $fillable = [
        'sku', 'nombre', 'descripcion', 'categoria', 'unidad',
        'stock_actual', 'stock_minimo', 'ubicacion', 'ultima_fecha_restock',
    ];

    protected function casts(): array
    {
        return [
            'ultima_fecha_restock' => 'date',
        ];
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class, 'inventario_id');
    }

    public function isBajoStock(): bool
    {
        return $this->stock_actual <= $this->stock_minimo;
    }

    public function scopeBajoStock($query)
    {
        return $query->whereColumn('stock_actual', '<=', 'stock_minimo');
    }

    public function scopeCategoria($query, string $categoria)
    {
        return $query->where('categoria', $categoria);
    }
}
