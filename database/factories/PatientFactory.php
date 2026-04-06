<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Patient> */
class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'folio'      => 'MK-' . now()->year . '-' . fake()->unique()->numerify('###'),
            'first_name' => fake()->firstName(),
            'last_name'  => fake()->lastName(),
            'birth_date' => fake()->dateTimeBetween('-60 years', '-18 years'),
            'gender'     => fake()->randomElement(['M', 'F']),
            'phone'      => fake()->phoneNumber(),
            'city'       => 'Guadalajara',
            'state'      => 'Jalisco',
            'status'     => 'active',
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function lead(): static
    {
        return $this->state(['status' => 'lead']);
    }

    public function discharged(): static
    {
        return $this->state(['status' => 'discharged']);
    }
}
