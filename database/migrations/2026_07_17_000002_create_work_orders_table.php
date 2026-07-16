<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->string('IDWO')->primary();
            $table->string('IDFormSA');
            $table->dateTime('WaktuWO');
            $table->string('StatusWO')->default('Open');
            $table->unsignedBigInteger('IDMekanik');
            $table->integer('TotalBayarJasa')->default(0);
            $table->integer('TotalBayarPart')->default(0);
            $table->integer('TotalBayarKeseluruhan')->default(0);
            $table->timestamps();

            $table->foreign('IDFormSA')->references('IDFormSA')->on('form_service_advisors');
            $table->foreign('IDMekanik')->references('id')->on('master_mekaniks');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
