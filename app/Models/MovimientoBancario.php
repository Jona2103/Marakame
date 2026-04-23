<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoBancario extends Model
{
    protected $table = 'movimientos_bancarios';

    protected $fillable = [
        'fecha_movimiento', 'descripcion', 'referencia', 'tipo', 'monto',
        'mes', 'anio', 'receipt_id', 'conciliado', 'conciliado_en',
        'conciliado_por', 'notas', 'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_movimiento' => 'date',
            'monto'            => 'decimal:2',
            'conciliado'       => 'boolean',
            'conciliado_en'    => 'datetime',
        ];
    }

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }

    public function conciliadoPor()
    {
        return $this->belongsTo(User::class, 'conciliado_por');
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function scopeNoConciliados($query)
    {
        return $query->where('conciliado', false);
    }

    public function scopePeriodo($query, int $mes, int $anio)
    {
        return $query->where('mes', $mes)->where('anio', $anio);
    }
}
