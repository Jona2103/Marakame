<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvolutionNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'author_id',
        'author_role',
        'note_date',
        'note_type',
        'subjective',
        'objective',
        'assessment',
        'plan',
        'content',
        'is_signed',
        'signed_at',
    ];

    protected function casts(): array
    {
        return [
            'note_date'  => 'datetime',
            'is_signed'  => 'boolean',
            'signed_at'  => 'datetime',
        ];
    }

    /**
     * Mapeo: rol → tipos de nota que puede crear.
     */
    public const ALLOWED_NOTE_TYPES = [
        'director'      => ['psychiatric', 'psychological', 'nursing', 'nutritional', 'social_work', 'general'],
        'doctor'        => ['psychiatric', 'general'],
        'psychologist'  => ['psychological', 'general'],
        'nurse'         => ['nursing', 'general'],
        'nutritionist'  => ['nutritional', 'general'],
        'social_worker' => ['social_work', 'general'],
    ];

    // ── Relationships ────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopeSigned($query)
    {
        return $query->where('is_signed', true);
    }

    public function scopeUnsigned($query)
    {
        return $query->where('is_signed', false);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('note_type', $type);
    }

    // ── Methods ──────────────────────────────────────────────

    /**
     * Firma la nota (la hace inmutable per NOM-004).
     */
    public function sign(): bool
    {
        if ($this->is_signed) {
            return false;
        }

        return $this->update([
            'is_signed' => true,
            'signed_at' => now(),
        ]);
    }

    /**
     * Verifica si un rol puede crear este tipo de nota.
     */
    public static function canRoleCreateType(string $role, string $noteType): bool
    {
        return in_array($noteType, self::ALLOWED_NOTE_TYPES[$role] ?? []);
    }
}
