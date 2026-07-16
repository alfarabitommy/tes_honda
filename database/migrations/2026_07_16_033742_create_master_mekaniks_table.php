<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_mekaniks', function (Blueprint $table) {
            $table->id();
            $table->string('KodeMekanik')->unique();
            $table->string('NamaMekanik');
            $table->string('NoTelp');
            $table->string('Spesialisasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_mekaniks');
    }
};
