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
        Schema::create('parameters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code', 50)->unique();
            $table->string('name', 150)->index();
            $table->string('default_unit', 50)->nullable();
            $table->string('test_method', 150)->nullable();
            $table->enum('default_formula_type', ['direct', 'dilution', 'titration', 'gravimetry', 'spectrophotometry', 'custom'])->default('direct');
            $table->json('formula_schema')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parameters');
    }
};