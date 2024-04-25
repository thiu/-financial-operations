<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FirstUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['id'=>1],
            ['id'=>1,
            'name' => 'Thiago Rocha Soares',
            'email'=> 'thiago.soares@coyder.com.br',
            'password'=> 123456,
            'cellphone' => '(11) 93304-9483'
        ]);
    }
}
