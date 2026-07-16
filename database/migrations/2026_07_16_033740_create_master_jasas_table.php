<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_jasas', function (Blueprint $table) {
            $table->string('IDJob')->primary();
            $table->string('KodeMotor');
            $table->string('Keterangan');
            $table->integer('Harga');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_jasas');
    }
};
