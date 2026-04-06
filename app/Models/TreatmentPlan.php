<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TreatmentPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'created_by',
        'author_role',
        'approved_by',
        'plan_date',
        'diagnosis_summary',
        'treatment_objectives',
        'pharmacological_plan',
        'psychological_plan',
        'nursing_plan',
        'nutritional_plan',
        'social_work_plan',
        'estimated_stay_days',
        'status',
        'next_review_date',
    ];

    protected function casts(): array
    {
        return [
            'plan_date'        => 'datetime',
            'next_review_date' => 'datetime',
        ];
    }

    // ── Accessors ────────────────────────────────────────────

    /**
     * ¿El plan necesita revisión? (next_review_date ya pasó)
     */
    public function getNeedsReviewAttribute(): bool
    {
        return $this->next_review_date && $this->next_review_date->isPast();
    }

    // ── Relationships ────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeNeedsReview($query)
    {
        return $query->where('status', 'active')
                     ->where('next_review_date', '<=', now());
    }
}
