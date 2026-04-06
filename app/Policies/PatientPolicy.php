<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    /**
     * Todos los roles autenticados pueden VER la lista de pacientes,
     * pero con datos filtrados por rol.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            'director', 'doctor', 'psychologist', 'nurse',
            'social_worker', 'nutritionist', 'receptionist',
        ]);
    }

    /**
     * Todos los roles clínicos pueden ver el expediente individual.
     */
    public function view(User $user, Patient $patient): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Solo Admisiones (social_worker, receptionist, director)
     * pueden registrar nuevos pacientes.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['director', 'social_worker', 'receptionist']);
    }

    /**
     * Datos personales: solo Admisiones y Director.
     * Datos clínicos: solo Doctor y Psicólogo.
     */
    public function update(User $user, Patient $patient): bool
    {
        return $user->hasAnyRole([
            'director', 'social_worker', 'receptionist', 'doctor', 'psychologist',
        ]);
    }

    /**
     * Solo Director puede eliminar pacientes (soft delete).
     */
    public function delete(User $user, Patient $patient): bool
    {
        return $user->isDirector();
    }
}
