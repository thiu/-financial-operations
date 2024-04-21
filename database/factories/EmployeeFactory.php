<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\Company;
use App\Models\WorkSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name,
            'birthday' => fake()->date('d/m/Y', '1990-01-01'),
            'maritial_status' => 'Solteiro',
            'admission_date' => fake()->date('d/m/Y', '2010-01-01'),
            'rg' => fake()->unique()->rg,
            'cpf' => fake()->unique()->cpf,
            'salary' => fake()->randomFloat(2, 2000, 15000),
            'additional' => 0,
            'contract' => 'CLT',
            'email' => fake()->unique()->safeEmail,
            'telephone'=> fake()->unique()->phoneNumber,
            'cellphone'=> fake()->unique()->cellphoneNumber,
            'address' => fake()->address,
            'city_id' => City::orderByRaw('RAND()')->first(),
            'company_id' => Company::orderByRaw('RAND()')->first(),
            'manager_id' => null,
            'department_id' => rand(1, 5),
            'work_schedule_id' => WorkSchedule::orderByRaw('RAND()')->first(),
            'is_manager' => false,
            'surcharge' => false,
            'trust_position' => false,
            'emergency_contact' => fake()->name,
            'emergency_telephone' => fake()->unique()->cellphoneNumber
        ];
    }
}
