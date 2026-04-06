<?php

namespace App\Policies;

use App\Models\TreatmentPlan;
use App\Models\User;

class TreatmentPlanPolicy
{
    /**
     * Todos los roles clínicos pueden VER planes de tratamiento.
     */
    public function view(User $user, TreatmentPlan $plan): bool
    {
        return $user->hasAnyRole([
            'director', 'doctor', 'psychologist', 'nurse',
            'social_worker', 'nutritionist',
        ]);
    }

    /**
     * Solo Doctor y Psicólogo pueden CREAR planes.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['director', 'doctor', 'psychologist']);
    }

    /**
     * REGLA CRÍTICA NOM-028:
     * Solo director, doctor y psicólogo pueden editar el plan.
     */
    public function update(User $user, TreatmentPlan $plan): bool
    {
        return $user->hasAnyRole(['director', 'doctor', 'psychologist']);
    }

    /**
     * ¿Puede editar el plan farmacológico?
     * SOLO el psiquiatra (doctor) y el director.
     */
    public function editPharmacologicalPlan(User $user, TreatmentPlan $plan): bool
    {
        return $user->hasAnyRole(['director', 'doctor']);
    }

    /**
     * ¿Puede editar el plan psicológico?
     */
    public function editPsychologicalPlan(User $user, TreatmentPlan $plan): bool
    {
        return $user->hasAnyRole(['director', 'doctor', 'psychologist']);
    }

    /**
     * ¿Puede aprobar/firmar el plan?
     * Solo el psiquiatra autoriza el plan completo.
     */
    public function approve(User $user, TreatmentPlan $plan): bool
    {
        return $user->hasAnyRole(['director', 'doctor']);
    }
}
