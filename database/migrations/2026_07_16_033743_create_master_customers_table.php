<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_customers', function (Blueprint $table) {
            $table->id();
            $table->string('KodeCustomer')->unique();
            $table->string('NamaCustomer');
            $table->string('NoTelp');
            $table->string('NoPolisi');
            $table->string('TipeKendaraan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_customers');
    }
};
