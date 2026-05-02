<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Helpers\PermissionHelper;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['id_usuario', 'correo', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id_usuario)) {
                $model->id_usuario = (string) Str::uuid();
            }
        });
    }

    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ── Relationships ───────────────────────────────────────

    public function personal()
    {
        return $this->hasOne(Personal::class, 'id_usuario', 'id_usuario');
    }

    public function getRoleAttribute(): ?string
    {
        $puesto = $this->personal?->puesto;
        
        return match($puesto) {
            'Director General', 'Director', 'director' => 'director',
            'Médico Psiquiatra', 'Médico', 'doctor' => 'doctor',
            'Psicóloga Clínica', 'Psicólogo', 'psychologist' => 'psychologist',
            'Enfermería', 'Enfermera', 'Enfermero', 'nurse' => 'nurse',
            'Trabajo Social', 'Trabajador Social', 'social_worker', 'trabajador_social' => 'social_worker',
            'Nutrición', 'Nutriólogo', 'Nutrióloga', 'nutritionist' => 'nutritionist',
            'Recepcionista', 'receptionist' => 'receptionist',
            'Finanzas', 'Contador', 'finance' => 'finance',
            'Jurídica', 'Abogado', 'legal' => 'legal',
            'Sistemas', 'TI', 'admin' => 'admin',
            default => $puesto,
        };
    }

    // ── Legacy Compatibility Accessors ──────────────────────

    public function getNameAttribute(): string
    {
        return trim(($this->personal?->nombre ?? '') . ' ' . ($this->personal?->apellido ?? ''));
    }

    public function getEmailAttribute(): string
    {
        return $this->correo ?? '';
    }

    public function getDepartmentAttribute(): ?string
    {
        return $this->personal?->areaRelation?->nombre ?? 'N/A';
    }

    public function getStatusAttribute(): string
    {
        return 'active';
    }

    public function getProfessionalLicenseAttribute(): ?string
    {
        return null;
    }

    public function getSpecialtyAttribute(): ?string
    {
        return null;
    }

    // ── Role Helpers ────────────────────────────────────────

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    /**
     * Check if user is a clinical role (can access patient data).
     */
    public function isClinical(): bool
    {
        return $this->hasAnyRole([
            'director', 'doctor', 'psychologist', 'nurse',
            'social_worker', 'nutritionist',
        ]);
    }

    public function isDirector(): bool
    {
        return $this->role === 'director';
    }

    /**
     * Verifica permisos usando el nuevo RBAC basado en rol_clave.
     */
    public function hasPermission(string $modulo, string $nivel = 'read'): bool
    {
        $rolClave = $this->personal?->rol_clave ?? '';
        return PermissionHelper::can($rolClave, $modulo, $nivel);
    }

    public function homeRoute(): string
    {
        $rolClave = $this->personal?->rol_clave ?? $this->role ?? '';

        // Roles que aterrizan directo en Citas, sin dashboard de módulo
        if (in_array($rolClave, ['receptionist', 'recepcion', 'asesora', 'social_worker'], true)) {
            return 'ADS.Citas.index';
        }

        $areaId = $this->personal?->id_area;

        return match((int) $areaId) {
            1 => 'DIR.dashboard', // Dirección General
            2 => 'CLI.dashboard', // Departamento Clínico
            3 => 'MED.dashboard', // Departamento Médico
            4 => 'ADS.dashboard', // Departamento de Admisiones
            5 => 'ADM.dashboard', // Departamento de Administración
            default => 'dashboard',
        };
    }

    // ── Relationships to other tables (may require DB updates) ──

    public function admissions()
    {
        return $this->hasMany(\App\Models\Admission::class, 'admitted_by');
    }

    public function therapySessions()
    {
        return $this->hasMany(\App\Models\TherapySession::class, 'therapist_id');
    }

    public function evolutionNotes()
    {
        return $this->hasMany(\App\Models\EvolutionNote::class, 'author_id');
    }
}
