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
        Schema::create('verification_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('test_request_id')->constrained('test_requests')->onDelete('cascade');
            $table->foreignId('sample_id')->nullable()->constrained('samples')->onDelete('set null');
            $table->foreignId('sample_test_parameter_id')->nullable()->constrained('sample_test_parameters')->onDelete('set null');
            $table->foreignId('actor_id')->constrained('users');
            $table->string('role_snapshot', 50);
            $table->enum('stage', [
                'analis_submit',
                'penyelia_verify',
                'manajer_teknis_validate',
                'kasi_approve',
            ])->index();
            $table->enum('action', ['submit', 'approve', 'reject_revision']);
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('stage', 'idx_vl_stage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verification_logs');
    }
};