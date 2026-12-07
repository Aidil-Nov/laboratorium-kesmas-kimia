<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 200)->index();
            $table->enum('origin_type', ['PT/CV', 'RSUD', 'Klinik', 'Puskesmas', 'Rumah Makan', 'Hotel', 'Lain-lain'])->index();
            $table->text('address');
            $table->string('phone', 50)->nullable();
            $table->string('external_ref_id', 100)->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};