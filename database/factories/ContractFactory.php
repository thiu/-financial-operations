<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Company;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'client_id' => Client::orderByRaw('RAND()')->first(),
            'company_id' => Company::orderByRaw('RAND()')->first(),
            'department_id' => Department::orderByRaw('RAND()')->first(),
            'number' => fake()->randomNumber,
            'scope' => fake()->sentence,
            'start_at' => fake()->date('d/m/Y', '2000-01-01'),
            'expire_at' => fake()->date('d/m/Y', '2000-01-01'),
            'expire_at' => fake()->date('d/m/Y', '2000-01-01'),
            'contact' => fake()->name,
            'telephone'=> fake()->unique()->phoneNumber,
            'email' => fake()->unique()->safeEmail,
            'observation' => fake()->sentence,
            'file' => null
        ];
    }
}