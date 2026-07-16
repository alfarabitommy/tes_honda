<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_work_orders', function (Blueprint $table) {
            $table->bigIncrements('IDDetail');
            $table->string('IDWO');
            $table->enum('JenisPenanganan', ['Jasa', 'Part']);
            $table->integer('Biaya');
            $table->string('Deskripsi');
            $table->integer('Qty')->nullable();
            $table->timestamps();

            $table->foreign('IDWO')->references('IDWO')->on('work_orders')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_work_orders');
    }
};
