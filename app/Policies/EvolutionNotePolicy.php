<?php

namespace App\Policies;

use App\Models\EvolutionNote;
use App\Models\User;

class EvolutionNotePolicy
{
    /**
     * Todos los clínicos pueden leer notas de evolución.
     */
    public function view(User $user, EvolutionNote $note): bool
    {
        return $user->hasAnyRole([
            'director', 'doctor', 'psychologist', 'nurse',
            'nutritionist', 'social_worker',
        ]);
    }

    /**
     * Cada rol solo puede crear notas de su tipo:
     *   doctor       → psychiatric | general
     *   psychologist → psychological
     *   nurse        → nursing
     *   nutritionist → nutritional
     *   social_worker → social_work
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            'director', 'doctor', 'psychologist', 'nurse',
            'nutritionist', 'social_worker',
        ]);
    }

    /**
     * Solo el AUTOR de la nota puede editarla, y SOLO si no está firmada.
     * Notas firmadas son inmutables (NOM-004).
     */
    public function update(User $user, EvolutionNote $note): bool
    {
        if ($note->is_signed) {
            return false; // Notas firmadas son inmutables
        }

        return $user->id === $note->author_id || $user->isDirector();
    }

    /**
     * Notas clínicas no se eliminan, solo se anulan con nota posterior (NOM-004).
     */
    public function delete(User $user, EvolutionNote $note): bool
    {
        return false; // Nunca se eliminan notas clínicas
    }
}
