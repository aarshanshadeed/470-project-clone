<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shelters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('ward_zone');
            $table->string('address');
            $table->unsignedInteger('total_capacity');
            $table->unsignedInteger('available_slots');
            $table->boolean('is_active')->default(true);
            $table->string('facilities')->nullable(); // e.g., Medical Aid, Clean Water, Women & Child Safe Zone
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shelters');
    }
};
