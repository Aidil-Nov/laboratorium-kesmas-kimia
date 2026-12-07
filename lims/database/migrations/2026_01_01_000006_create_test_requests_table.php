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
        Schema::create('test_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('fpps_number', 100)->unique();
            $table->string('lhu_number', 100)->unique()->nullable();
            $table->foreignId('customer_id')->constrained('customers');
            $table->date('request_date')->index();
            $table->enum('delivery_type', ['antar_sendiri', 'sampling_lokasi']);
            $table->date('sampling_date')->nullable()->index();
            $table->unsignedInteger('total_samples')->default(1);
            $table->decimal('total_tariff', 15, 2)->default(0.00);
            $table->enum('status', [
                'scheduled_sampling',
                'registered',
                'in_testing',
                'pending_penyelia',
                'pending_manajer_teknis',
                'pending_kasi',
                'approved',
                'revision',
            ])->index();
            $table->enum('source_system', ['internal', 'mikrobiologi_api'])->default('internal');
            $table->string('external_fpps_ref', 100)->nullable()->index();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->datetime('approved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('request_date', 'idx_tr_request_date');
            $table->index('sampling_date', 'idx_tr_sampling_date');
            $table->index('status', 'idx_tr_status');
            $table->index('external_fpps_ref', 'idx_tr_ext_fpps');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_requests');
    }
};