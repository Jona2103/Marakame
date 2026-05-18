<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'folio',
        'id_aspirante',
        'first_name',
        'last_name',
        'middle_name',
        'birth_date',
        'gender',
        'curp',
        'phone',
        'emergency_phone',
        'emergency_contact_name',
        'emergency_contact_relationship',
        'address',
        'city',
        'state',
        'zip',
        'blood_type',
        'allergies',
        'primary_diagnosis_cie10',
        'secondary_diagnosis_cie10',
        'pre_diagnosis_notes',
        'status',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    // ── Accessors ────────────────────────────────────────────

    /**
     * Nombre completo: "Apellido, Nombre"
     */
    public function getFullNameAttribute(): string
    {
        $name = "{$this->last_name}, {$this->first_name}";
        if ($this->middle_name) {
            $name .= " {$this->middle_name}";
        }
        return $name;
    }

    /**
     * Edad calculada desde birth_date.
     */
    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    // ── Relationships ────────────────────────────────────────

    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }

    public function activeAdmission()
    {
        return $this->hasOne(Admission::class)->where('status', 'active')->latestOfMany('admission_date');
    }

    public function vitalSigns()
    {
        return $this->hasMany(VitalSign::class);
    }

    public function valoracionesMedicas()
    {
        return $this->hasMany(ValoracionMedica::class);
    }

    public function latestValoracion()
    {
        return $this->hasOne(ValoracionMedica::class)->latestOfMany('fecha_hora');
    }

    public function historiasClincias()
    {
        return $this->hasMany(HistoriaClinica::class);
    }

    public function latestHistoriaClinica()
    {
        return $this->hasOne(HistoriaClinica::class)->latestOfMany('fecha');
    }

    public function latestVitals()
    {
        return $this->hasOne(VitalSign::class)->latestOfMany('recorded_at');
    }

    public function therapySessions()
    {
        return $this->hasMany(TherapySession::class);
    }

    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }

    public function treatmentPlans()
    {
        return $this->hasMany(TreatmentPlan::class);
    }

    public function activeTreatmentPlan()
    {
        return $this->hasOne(TreatmentPlan::class)->where('status', 'active')->latestOfMany('plan_date');
    }

    public function evolutionNotes()
    {
        return $this->hasMany(EvolutionNote::class);
    }

    public function clinicalDocuments()
    {
        return $this->hasMany(ClinicalDocument::class);
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopeActive($query)
    {
        // 'scheduled' = apto por valoración médica (estado real de paciente internado)
        // 'active'    = estado explícito tras confirmar ingreso
        return $query->whereIn('status', ['active', 'scheduled']);
    }

    public function scopeLeads($query)
    {
        return $query->where('status', 'lead');
    }

    public function scopeDischarged($query)
    {
        return $query->where('status', 'discharged');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('first_name', 'like', "%{$term}%")
              ->orWhere('last_name', 'like', "%{$term}%")
              ->orWhere('folio', 'like', "%{$term}%")
              ->orWhere('curp', 'like', "%{$term}%");
        });
    }
}
