<?php

namespace Database\Seeders;

use App\Models\Jenisikan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JenisikanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Jenisikan::insert([
            ['name' => 'Ikan Tenggiri'],
            ['name' => 'Ikan Kakap'],
            ['name' => 'Ikan Kerapu'],
        ]);
    }
}
