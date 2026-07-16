<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MasterJasaSeeder::class,
            MasterPartSeeder::class,
            MasterMekanikSeeder::class,
            MasterCustomerSeeder::class,
        ]);
    }
}
