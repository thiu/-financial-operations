<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            WorkScheduleSeeder::class,
            FirstUserSeeder::class,
            UserSeeder::class,
            CountryTableSeeder::class,
            StatesTableSeeder::class,
            CitiesTableSeeder::class,
            ClientSeeder::class,
            RolesAndPermissionsSeeder::class,
            CompanySeeder::class,
            DepartmentTableSeeder::class,
            BankSeeder::class,
            BankAccountSeeder::class,
            ClientContractSeeder::class
        ]);
    }
}
