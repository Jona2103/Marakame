<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FacturaGlobal extends Model
{
    use SoftDeletes;

    protected $table = 'facturas_globales';

    protected $fillable = [
        'folio_factura', 'fecha_emision', 'mes_cubierto', 'anio_cubierto',
        'monto_total', 'recibo_inicio_id', 'recibo_fin_id', 'cantidad_recibos',
        'uuid_cfdi', 'ruta_xml', 'ruta_pdf', 'creado_por', 'estatus',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
            'monto_total'   => 'decimal:2',
        ];
    }

    public function reciboInicio()
    {
        return $this->belongsTo(Receipt::class, 'recibo_inicio_id');
    }

    public function reciboFin()
    {
        return $this->belongsTo(Receipt::class, 'recibo_fin_id');
    }

    public function creadoPor()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function scopeBorrador($query)
    {
        return $query->where('estatus', 'borrador');
    }

    public function scopeEmitida($query)
    {
        return $query->where('estatus', 'emitida');
    }

    public function getNombreMesAttribute(): string
    {
        $meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        return $meses[$this->mes_cubierto] ?? '—';
    }
}
