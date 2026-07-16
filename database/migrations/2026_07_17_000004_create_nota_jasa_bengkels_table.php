<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nota_jasa_bengkels', function (Blueprint $table) {
            $table->string('IDNJB')->primary();
            $table->string('IDWO');
            $table->dateTime('WaktuNJB');
            $table->unsignedBigInteger('IDMekanik');
            $table->string('TipeUnit');
            $table->timestamps();

            $table->foreign('IDWO')->references('IDWO')->on('work_orders')->onDelete('cascade');
            $table->foreign('IDMekanik')->references('id')->on('master_mekaniks');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nota_jasa_bengkels');
    }
};
