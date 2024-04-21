<?php

namespace Database\Seeders;

use App\Models\WorkSchedule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WorkSchedule::firstOrCreate(['description' => 'Horário Comercial', 'base_hours' => 220]);
        WorkSchedule::firstOrCreate(['description' => '12x36', 'base_hours' => 180]);
    }
}
