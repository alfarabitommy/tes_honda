<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nota_suku_cadang_s_o', function (Blueprint $table) {
            $table->string('NoNSC')->primary();
            $table->dateTime('TglNSC');
            $table->unsignedBigInteger('IDCustomer');
            $table->string('IDWO');
            $table->integer('Amount');
            $table->integer('DiskonPart')->default(0);
            $table->integer('TotalAmount');
            $table->timestamps();

            $table->foreign('IDCustomer')->references('id')->on('master_customers');
            $table->foreign('IDWO')->references('IDWO')->on('work_orders')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nota_suku_cadang_s_o');
    }
};
