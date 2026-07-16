<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_parts', function (Blueprint $table) {
            $table->string('PartNumber')->primary();
            $table->string('NamaPart');
            $table->integer('Harga');
            $table->integer('QtyStock');
            $table->integer('QtyRFS');
            $table->integer('QtyBook');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_parts');
    }
};
