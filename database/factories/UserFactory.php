<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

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
            'identifier' => (string) fake()->unique()->numerify('007#######'),
            'password_hash' => static::$password ??= Hash::make('password123'),
            'role' => User::ROLE_MEMBER,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the user is a cashier.
     */
    public function cashier(): static
    {
        return $this->state(fn (array $attributes): array => [
            'identifier' => 'KASIR'.fake()->unique()->numerify('##'),
            'role' => User::ROLE_KASIR,
        ]);
    }
}
