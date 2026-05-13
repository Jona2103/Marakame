<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Admission extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'admitted_by',
        'author_role',
        'admission_date',
        'discharge_date',
        'admission_type',
        'bed_number',
        'status',
        'admission_reason',
        'belongings_inventory',
        'discharge_reason',
        'discharge_recommendations',
        'discharge_type',
        'responsible_family_member',
        'responsible_relationship',
        'responsible_phone',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'datetime',
            'discharge_date' => 'datetime',
        ];
    }

    // ── Accessors ────────────────────────────────────────────

    /**
     * Días de estancia (desde ingreso hasta egreso o hasta hoy).
     */
    public function getStayDaysAttribute(): int
    {
        $end = $this->discharge_date ?? now();

        return (int) $this->admission_date->diffInDays($end);
    }

    // ── Relationships ────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function admittedBy()
    {
        return $this->belongsTo(User::class, 'admitted_by');
    }

    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }

    public function protocoloDetox()
    {
        return $this->hasMany(ProtocoloDesintoxicacion::class);
    }

    public function protocoloDetoxActivo()
    {
        return $this->hasOne(ProtocoloDesintoxicacion::class)->where('estado', 'activo');
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeDischarged($query)
    {
        return $query->where('status', 'discharged');
    }
}
