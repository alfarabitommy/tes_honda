<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterJasa;

class MasterJasaSeeder extends Seeder
{
    public function run(): void
    {
        MasterJasa::insert([
            ['IDJob' => '00000BL063', 'KodeMotor' => 'BL-063', 'Keterangan' => 'Ganti Oli Mesin', 'Harga' => 85000],
            ['IDJob' => '00000BL105', 'KodeMotor' => 'BL-105', 'Keterangan' => 'Tune Up Mesin', 'Harga' => 150000],
            ['IDJob' => '00000BL210', 'KodeMotor' => 'BL-210', 'Keterangan' => 'Ganti Kampas Rem Depan', 'Harga' => 75000],
            ['IDJob' => '00000BL312', 'KodeMotor' => 'BL-312', 'Keterangan' => 'Ganti Kampas Rem Belakang', 'Harga' => 75000],
            ['IDJob' => '00000BL440', 'KodeMotor' => 'BL-440', 'Keterangan' => 'Service CVT', 'Harga' => 200000],
            ['IDJob' => '00000BL505', 'KodeMotor' => 'BL-505', 'Keterangan' => 'Ganti Ban Depan', 'Harga' => 35000],
            ['IDJob' => '00000BL600', 'KodeMotor' => 'BL-600', 'Keterangan' => 'Ganti Ban Belakang', 'Harga' => 35000],
            ['IDJob' => '00000BL701', 'KodeMotor' => 'BL-701', 'Keterangan' => 'Cuci Karburator', 'Harga' => 65000],
            ['IDJob' => '00000BL802', 'KodeMotor' => 'BL-802', 'Keterangan' => 'Ganti Aki', 'Harga' => 25000],
            ['IDJob' => '00000BL903', 'KodeMotor' => 'BL-903', 'Keterangan' => 'Balancing Roda', 'Harga' => 50000],
        ]);
    }
}
