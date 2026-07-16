<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterMekanik;

class MasterMekanikSeeder extends Seeder
{
    public function run(): void
    {
        MasterMekanik::insert([
            ['KodeMekanik' => 'MK-001', 'NamaMekanik' => 'Budi Santoso', 'NoTelp' => '081234567890', 'Spesialisasi' => 'Mesin'],
            ['KodeMekanik' => 'MK-002', 'NamaMekanik' => 'Andi Wijaya', 'NoTelp' => '081298765432', 'Spesialisasi' => 'Kelistrikan'],
            ['KodeMekanik' => 'MK-003', 'NamaMekanik' => 'Cecep Suherman', 'NoTelp' => '081356789012', 'Spesialisasi' => 'Mesin, CVT'],
            ['KodeMekanik' => 'MK-004', 'NamaMekanik' => 'Dedi Irawan', 'NoTelp' => '081478901234', 'Spesialisasi' => 'Suspensi'],
            ['KodeMekanik' => 'MK-005', 'NamaMekanik' => 'Eko Prasetyo', 'NoTelp' => '081590123456', 'Spesialisasi' => null],
        ]);
    }
}
