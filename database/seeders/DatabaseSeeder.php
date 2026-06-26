<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memanggil Seeder Utama Enterprise
        $this->call([
            RoleAndUserSeeder::class,
        ]);
    }
}