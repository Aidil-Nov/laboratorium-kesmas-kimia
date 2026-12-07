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
        Schema::create('samples', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('test_request_id')->constrained('test_requests')->onDelete('cascade');
            $table->foreignId('sample_category_id')->constrained('sample_categories');
            $table->string('sample_code', 100)->unique();
            $table->string('sample_label', 150)->nullable();
            $table->text('condition_notes')->nullable();
            $table->enum('status', [
                'pending',
                'in_testing',
                'pending_penyelia',
                'pending_manajer_teknis',
                'pending_kasi',
                'approved',
                'revision',
            ])->index();
            $table->softDeletes();
            $table->timestamps();

            $table->index('status', 'idx_samples_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('samples');
    }
};