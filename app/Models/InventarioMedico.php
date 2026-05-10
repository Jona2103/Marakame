<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventarioMedico extends Model
{
    use SoftDeletes;

    protected $table = 'inventario_medico';

    protected $fillable = [
        'inventario_id',
        'tipo',
        'nombre',
        'descripcion',
        'presentacion',
        'cantidad_por_caja',
        'stock_actual',
        'stock_minimo',
    ];

    public function inventario()
    {
        return $this->belongsTo(Inventario::class, 'inventario_id');
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoInventarioMedico::class, 'inventario_medico_id');
    }

    public function isBajoStock(): bool
    {
        return $this->stock_actual <= $this->stock_minimo;
    }

    public function scopeBajoStock($query)
    {
        return $query->whereColumn('stock_actual', '<=', 'stock_minimo');
    }

    public function scopeTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }
}
