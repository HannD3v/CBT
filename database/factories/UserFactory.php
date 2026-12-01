<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => $this->faker->randomElement(['siswa', 'pembina']),
            'class_id' => $this->faker->randomElement([null, SchoolClass::inRandomOrder()->first()?->id]),
        ];
    }

    public function siswa(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => 'siswa',
            'class_id' => $attributes['class_id'] ?? SchoolClass::factory(),
        ]);
    }

    public function pembina(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => 'pembina',
            'class_id' => null,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }
}
