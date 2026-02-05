<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('divisions')->insert([
            ['name' => 'Marketing'],
            ['name' => 'Admin'],
            ['name' => 'Teknisi'],
            ['name' => 'Produksi'],
            ['name' => 'Gudang'],
        ]);
    }
}
