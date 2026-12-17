<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('batch_code')->unique();
            $table->string('package_summary'); // e.g., "Standard Aid Bundle (2 Blankets, 5L Water, Dry Food)"
            $table->string('dispatch_hub');    // e.g., "Badda Central Warehouse"
            $table->string('delivery_status')->default('in_transit'); // in_transit, delivered, issue_reported
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_logs');
    }
};
