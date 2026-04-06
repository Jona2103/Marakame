<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => 'doctor',
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /** Director role. */
    public function director(): static
    {
        return $this->state(['role' => 'director']);
    }

    /** Doctor role. */
    public function doctor(): static
    {
        return $this->state(['role' => 'doctor']);
    }

    /** Nurse role. */
    public function nurse(): static
    {
        return $this->state(['role' => 'nurse']);
    }

    /** Psychologist role. */
    public function psychologist(): static
    {
        return $this->state(['role' => 'psychologist']);
    }

    /** Receptionist role. */
    public function receptionist(): static
    {
        return $this->state(['role' => 'receptionist']);
    }

    /** Finance role. */
    public function finance(): static
    {
        return $this->state(['role' => 'finance']);
    }
}
