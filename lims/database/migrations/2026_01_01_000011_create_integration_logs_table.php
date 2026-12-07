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
        Schema::create('integration_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('partner_system', 100)->default('mikrobiologi');
            $table->enum('direction', ['inbound', 'outbound']);
            $table->string('endpoint', 255);
            $table->string('fpps_number', 100)->nullable()->index();
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->enum('status', ['success', 'failed']);
            $table->timestamp('created_at')->useCurrent();

            $table->index('fpps_number', 'idx_il_fpps');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('integration_logs');
    }
};