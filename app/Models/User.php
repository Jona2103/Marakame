<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'professional_license', 'specialty', 'department', 'status', 'phone'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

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

    /**
     * Check if user is director (full access).
     */
    public function isDirector(): bool
    {
        return $this->role === 'director';
    }

    public function homeRoute(): string
    {
        return match($this->role) {
            'social_worker', 'receptionist' => 'ADS.dashboard',
            'doctor', 'psychologist'        => 'CLI.dashboard',
            'nurse', 'nutritionist'         => 'MED.dashboard',
            'finance'                       => 'ADM.dashboard',
            'director', 'admin'             => 'DIR.dashboard',
            default                         => 'dashboard',
        };
    }

    // ── Relationships ───────────────────────────────────────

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
