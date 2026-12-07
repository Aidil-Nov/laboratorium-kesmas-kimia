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
        Schema::create('sample_test_parameters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('sample_id')->constrained('samples')->onDelete('cascade');
            $table->foreignId('sample_category_parameter_id')->constrained('sample_category_parameters');
            $table->foreignId('assigned_analyst_id')->nullable()->constrained('users');
            $table->date('analysis_date')->nullable()->index();
            $table->enum('input_mode', ['direct', 'formula'])->default('direct');
            $table->string('formula_type_used', 50)->nullable();
            $table->json('raw_data')->nullable();
            $table->decimal('calculated_value', 15, 4)->nullable();
            $table->decimal('final_value_numeric', 15, 4)->nullable();
            $table->string('final_value_text', 255)->nullable();
            $table->enum('compliance_status', ['PENDING', 'MS', 'TMS', 'N/A'])->default('PENDING')->index();
            $table->enum('item_status', [
                'assigned',
                'submitted',
                'revision_requested',
                'verified_penyelia',
                'validated_mt',
                'approved',
            ])->default('assigned')->index();
            $table->text('revision_notes')->nullable();
            $table->string('unit_snapshot', 50)->nullable();
            $table->enum('comparison_type_snapshot', ['range', 'max', 'min', 'exact', 'none']);
            $table->decimal('min_value_snapshot', 15, 4)->nullable();
            $table->decimal('max_value_snapshot', 15, 4)->nullable();
            $table->string('exact_value_snapshot', 255)->nullable();
            $table->string('standard_label_snapshot', 255);
            $table->decimal('tariff_snapshot', 15, 2)->default(0.00);
            $table->datetime('submitted_at')->nullable();
            $table->timestamps();

            $table->index('assigned_analyst_id', 'idx_stp_analyst');
            $table->index('analysis_date', 'idx_stp_analysis_date');
            $table->index('compliance_status', 'idx_stp_compliance');
            $table->index('item_status', 'idx_stp_item_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sample_test_parameters');
    }
};