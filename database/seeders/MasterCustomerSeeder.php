<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterCustomer;

class MasterCustomerSeeder extends Seeder
{
    public function run(): void
    {
        MasterCustomer::insert([
            ['KodeCustomer' => 'CUS-001', 'NamaCustomer' => 'Ahmad Fauzi', 'NoTelp' => '081298765432', 'NoPolisi' => 'B 1234 XYZ', 'TipeKendaraan' => 'Honda Beat 2020'],
            ['KodeCustomer' => 'CUS-002', 'NamaCustomer' => 'Siti Nurhaliza', 'NoTelp' => '081356789012', 'NoPolisi' => 'B 5678 ABC', 'TipeKendaraan' => 'Yamaha NMAX 2021'],
            ['KodeCustomer' => 'CUS-003', 'NamaCustomer' => 'Rudi Hartono', 'NoTelp' => '081478901234', 'NoPolisi' => 'D 9999 ZZ', 'TipeKendaraan' => 'Honda Vario 2019'],
            ['KodeCustomer' => 'CUS-004', 'NamaCustomer' => 'Dewi Lestari', 'NoTelp' => '081590123456', 'NoPolisi' => 'B 1111 AA', 'TipeKendaraan' => 'Honda Scoopy 2022'],
            ['KodeCustomer' => 'CUS-005', 'NamaCustomer' => 'Bambang Prasetyo', 'NoTelp' => '081601234567', 'NoPolisi' => 'B 2222 BB', 'TipeKendaraan' => null],
            ['KodeCustomer' => 'CUS-006', 'NamaCustomer' => 'Rina Marlina', 'NoTelp' => '081712345678', 'NoPolisi' => 'F 3333 CC', 'TipeKendaraan' => 'Suzuki Address 2020'],
            ['KodeCustomer' => 'CUS-007', 'NamaCustomer' => 'Hendra Gunawan', 'NoTelp' => '081823456789', 'NoPolisi' => 'B 4444 DD', 'TipeKendaraan' => 'Honda PCX 2023'],
        ]);
    }
}
