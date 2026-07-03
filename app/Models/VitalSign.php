<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VitalSign extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'protocolo_detox_id',
        'recorded_by',
        'author_role',
        'recorded_at',
        'temperature',
        'systolic_bp',
        'diastolic_bp',
        'heart_rate',
        'respiratory_rate',
        'oxygen_saturation',
        'weight',
        'height',
        'glucose_level',
        'pain_scale',
        'observations',
        'is_alert_triggered',
    ];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
            'temperature' => 'decimal:1',
            'weight' => 'decimal:1',
            'height' => 'decimal:2',
            'is_alert_triggered' => 'boolean',
        ];
    }

    // ── Accessors ────────────────────────────────────────────

    /**
     * Presión arterial formateada: "120/80 mmHg"
     */
    public function getBloodPressureAttribute(): ?string
    {
        if ($this->systolic_bp && $this->diastolic_bp) {
            return "{$this->systolic_bp}/{$this->diastolic_bp} mmHg";
        }

        return null;
    }

    // ── Relationships ────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function protocoloDetox()
    {
        return $this->belongsTo(ProtocoloDesintoxicacion::class, 'protocolo_detox_id');
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopeAlerts($query)
    {
        return $query->where('is_alert_triggered', true);
    }

    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('recorded_at', '>=', now()->subHours($hours));
    }
}
