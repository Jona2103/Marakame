<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicamentoControlado extends Model
{
    protected $table = 'medicamentos_controlados';

    const CLAVES = [
        1 => 'Protocolo',
        2 => 'Stock',
        3 => 'SSN',
        4 => 'Paciente',
        5 => 'Donado',
    ];

    const VIAS = ['VO', 'IV', 'IM', 'SC', 'SL', 'INH', 'TPC'];

    protected $fillable = [
        'inventario_medico_id',
        'patient_id',
        'admission_id',
        'registrado_por',
        'fecha',
        'hora',
        'medicamento',
        'clave',
        'presentacion',
        'cantidad',
        'unidad_cantidad',
        'via_administracion',
        'nombre_autorizo',
        'nombre_administro',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha'    => 'date',
            'cantidad' => 'decimal:2',
            'clave'    => 'integer',
        ];
    }

    // ── Accessors ─────────────────────────────────────────────

    public function getClaveTextoAttribute(): string
    {
        return self::CLAVES[$this->clave] ?? "Clave {$this->clave}";
    }

    // ── Relationships ──────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function inventarioMedico()
    {
        return $this->belongsTo(InventarioMedico::class, 'inventario_medico_id');
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
