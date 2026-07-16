<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterPart;

class MasterPartSeeder extends Seeder
{
    public function run(): void
    {
        MasterPart::insert([
            ['PartNumber' => '42711K59A12', 'NamaPart' => 'Kampas Rem Depan', 'Harga' => 150000, 'QtyStock' => 10, 'QtyRFS' => 2, 'QtyBook' => 1],
            ['PartNumber' => '42712K59A13', 'NamaPart' => 'Kampas Rem Belakang', 'Harga' => 140000, 'QtyStock' => 8, 'QtyRFS' => 3, 'QtyBook' => 0],
            ['PartNumber' => '51400K59A10', 'NamaPart' => 'Oli Mesin 1L', 'Harga' => 65000, 'QtyStock' => 50, 'QtyRFS' => 10, 'QtyBook' => 5],
            ['PartNumber' => '52000K59A20', 'NamaPart' => 'Filter Oli', 'Harga' => 35000, 'QtyStock' => 30, 'QtyRFS' => 5, 'QtyBook' => 2],
            ['PartNumber' => '53000K59A30', 'NamaPart' => 'Busi NGK', 'Harga' => 45000, 'QtyStock' => 25, 'QtyRFS' => 4, 'QtyBook' => 1],
            ['PartNumber' => '54000K59A40', 'NamaPart' => 'Belt CVT', 'Harga' => 185000, 'QtyStock' => 12, 'QtyRFS' => 2, 'QtyBook' => 1],
            ['PartNumber' => '55000K59A50', 'NamaPart' => 'Accu 12V', 'Harga' => 275000, 'QtyStock' => 8, 'QtyRFS' => 1, 'QtyBook' => 0],
            ['PartNumber' => '56000K59A60', 'NamaPart' => 'Ban Depan 90/90', 'Harga' => 250000, 'QtyStock' => 6, 'QtyRFS' => 2, 'QtyBook' => 0],
            ['PartNumber' => '56001K59A61', 'NamaPart' => 'Ban Belakang 100/90', 'Harga' => 275000, 'QtyStock' => 6, 'QtyRFS' => 1, 'QtyBook' => 1],
            ['PartNumber' => '57000K59A70', 'NamaPart' => 'Rantai Keteng', 'Harga' => 95000, 'QtyStock' => 15, 'QtyRFS' => 3, 'QtyBook' => 0],
        ]);
    }
}
