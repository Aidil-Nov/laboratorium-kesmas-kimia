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
        Schema::create('sample_category_parameters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('sample_category_id')->constrained('sample_categories');
            $table->foreignId('parameter_id')->constrained('parameters');
            $table->string('unit', 50)->nullable();
            $table->enum('comparison_type', ['range', 'max', 'min', 'exact', 'none'])->default('max');
            $table->decimal('min_value', 15, 4)->nullable();
            $table->decimal('max_value', 15, 4)->nullable();
            $table->string('exact_value', 255)->nullable();
            $table->string('standard_label', 255);
            $table->decimal('tariff', 15, 2)->default(0.00);
            $table->string('regulation_ref', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['sample_category_id', 'parameter_id'], 'uq_category_parameter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sample_category_parameters');
    }
};