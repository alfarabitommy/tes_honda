<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_service_advisors', function (Blueprint $table) {
            $table->string('IDFormSA')->primary();
            $table->unsignedBigInteger('IDCustomer');
            $table->dateTime('WaktuFormSA');
            $table->text('KeluhanKonsumen');
            $table->string('NoPlat');
            $table->timestamps();

            $table->foreign('IDCustomer')->references('id')->on('master_customers');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_service_advisors');
    }
};
