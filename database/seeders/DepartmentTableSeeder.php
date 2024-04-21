<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Department::firstOrCreate(['cost_center' => 1, 'description' => 'TI']);
        Department::firstOrCreate(['cost_center' => 2, 'description' => 'Administrativo']);
        Department::firstOrCreate(['cost_center' => 3, 'description' => 'RH']);
        Department::firstOrCreate(['cost_center' => 4, 'description' => 'Comercial']);
        Department::firstOrCreate(['cost_center' => 5, 'description' => 'Juridico']);
    }
}
