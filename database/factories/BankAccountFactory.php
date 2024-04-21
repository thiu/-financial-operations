<?php

namespace Database\Factories;

use App\Models\Bank;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BankAccount>
 */
class BankAccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'agency' => fake()->buildingNumber,
            'account' => fake()->unique()->bankAccountNumber,
            'bank_id' => Bank::orderByRaw('RAND()')->first(),
            'employee_id' => Employee::factory(),
            'pix' => fake()->unique()->safeEmail
        ];
    }
}
