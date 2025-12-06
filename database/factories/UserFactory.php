<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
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
        $genders = ['male', 'female', 'other'];
        $hasEmail = fake()->boolean(80); // 80% chance of having email

        return [
            'phone_number' => '0' . fake()->unique()->numerify('#########'), // Vietnamese phone format
            'full_name' => fake()->name(),
            'email' => $hasEmail ? fake()->unique()->safeEmail() : null,
            'password' => static::$password ??= Hash::make('password'),
            'gender' => fake()->optional()->randomElement($genders),
            'date_of_birth' => fake()->optional()->date('Y-m-d', '-18 years'),
            'status' => fake()->randomElement(['active', 'inactive']),
            'default_cluster_id' => fake()->optional()->numberBetween(1, 10),
            'avatar_url' => fake()->optional()->imageUrl(200, 200, 'people'),
            'referral_code_id' => fake()->optional()->numberBetween(1, 50),
            'notification_enabled' => fake()->boolean(70), // 70% chance of being true
            'email_verified_at' => fake()->optional(0.8)->dateTime(), // 80% chance of being verified
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}