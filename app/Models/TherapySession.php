<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TherapySession extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'therapist_id',
        'author_role',
        'session_date',
        'session_type',
        'modality',
        'duration_minutes',
        'session_topic',
        'patient_mood',
        'session_notes',
        'homework',
        'next_session_plan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'datetime',
        ];
    }

    // ── Relationships ────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function therapist()
    {
        return $this->belongsTo(User::class, 'therapist_id');
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('session_date', today());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('session_date', '>=', now())
                     ->where('status', 'scheduled')
                     ->orderBy('session_date');
    }
}
