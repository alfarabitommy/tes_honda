<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nota_suku_cadang_h3', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('NoNSC');
            $table->string('PartNumber');
            $table->integer('Qty');
            $table->integer('Harga');
            $table->integer('JumlahBayar');
            $table->string('IDWO');
            $table->timestamps();

            $table->foreign('NoNSC')->references('NoNSC')->on('nota_suku_cadang_s_o')->onDelete('cascade');
            $table->foreign('PartNumber')->references('PartNumber')->on('master_parts');
            $table->foreign('IDWO')->references('IDWO')->on('work_orders')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nota_suku_cadang_h3');
    }
};
