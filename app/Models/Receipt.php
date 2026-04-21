<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receipt extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'receipt_folio', 'patient_id', 'admission_id', 'created_by', 'author_role',
        'amount', 'concept', 'payment_method', 'reference_number', 'status',
        'payment_date', 'cfdi_uuid', 'notes',
        // Campos del manual operativo (Interfaz A)
        'nombre_pagador', 'direccion_pagador', 'cp_pagador', 'rfc_pagador',
        'telefono_pagador', 'clave_paciente', 'monto_tratamiento',
        'monto_programa_familiar', 'tipo_pago', 'importe_con_letra',
        'firma_pagador', 'firma_receptor', 'verificado_por', 'verificado_en',
        'fecha_deposito_banco', 'referencia_deposito_banco',
    ];

    protected function casts(): array
    {
        return [
            'amount'                  => 'decimal:2',
            'monto_tratamiento'       => 'decimal:2',
            'monto_programa_familiar' => 'decimal:2',
            'payment_date'            => 'date',
            'fecha_deposito_banco'    => 'date',
            'verificado_en'           => 'datetime',
            'firma_pagador'           => 'boolean',
            'firma_receptor'          => 'boolean',
        ];
    }

    public function getFormattedAmountAttribute(): string
    {
        return '$' . number_format((float) $this->amount, 2);
    }

    // ── Relationships ────────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verificadoPor()
    {
        return $this->belongsTo(User::class, 'verificado_por');
    }

    public function facturaGlobal()
    {
        return $this->hasOne(FacturaGlobal::class, 'recibo_inicio_id')
            ->orWhere('recibo_fin_id', $this->id);
    }

    // ── Scopes ───────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeUnverified($query)
    {
        return $query->whereNull('verificado_por');
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('verificado_por');
    }
}
