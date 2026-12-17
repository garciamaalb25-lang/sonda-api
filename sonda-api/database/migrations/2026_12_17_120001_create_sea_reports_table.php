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
        Schema::create('sea_reports', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->decimal('visibility', 5, 2);
            $table->decimal('water_temperature', 4, 1);
            $table->string('wind_direction');
            $table->decimal('wave_height', 4, 2);
            $table->text('comment')->nullable();
            $table->foreignId('zone_id')->constrained()->cascadeOnDelete();
            $table->foreignId('spot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sea_reports');
    }
};
