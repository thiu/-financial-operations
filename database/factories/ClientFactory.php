<?php

namespace Database\Factories;

use App\Models\City;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company,
            'cnpj' => fake()->unique()->cnpj,
            'contact' => fake()->name,
            'email' => fake()->unique()->safeEmail,
            'telephone' => fake()->phoneNumber,
            'cellphone' => fake()->cellphoneNumber,
            'city_id' => City::orderByRaw('RAND()')->first(),
        ];
    }
}
