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
        Schema::create('sampling_schedules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('test_request_id')->constrained('test_requests')->onDelete('cascade');
            $table->date('planned_date')->index();
            $table->datetime('actual_date')->nullable();
            $table->text('location_address');
            $table->foreignId('officer_id')->nullable()->constrained('users');
            $table->string('officer_name', 150)->nullable();
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled')->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('planned_date', 'idx_ss_planned_date');
            $table->index('status', 'idx_ss_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sampling_schedules');
    }
};