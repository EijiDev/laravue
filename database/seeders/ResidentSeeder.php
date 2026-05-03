<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResidentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('residents')->insert([
            'last_name' => 'Castro',
            'first_name' => 'Jacky',
            'middle_name' => 'B.',
            'date_of_birth' => '2005-03-25',
            'age' => 25,
            'gender' => 'male'
        ]);
    }
}
