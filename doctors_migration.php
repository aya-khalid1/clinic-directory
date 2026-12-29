<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the main 'doctors' table with appropriate constraints for Phase 2 CRUD.
     */
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Core doctor & clinic directory information
            $table->string('name', 120);
            $table->string('specialty', 80);
            $table->string('clinic_name', 120);
            $table->string('city', 50); // Amman, Zarqa, Irbid
            $table->string('phone', 25)->unique();
            $table->string('working_days', 120);
            $table->string('working_hours', 60);

            // Experience, consultation fee & availability status
            $table->unsignedTinyInteger('experience_years')->default(1);
            $table->decimal('consultation_fee', 6, 2)->default(20.00);
            $table->boolean('is_available')->default(true);

            // Optional profile biography
            $table->text('bio')->nullable();

            // Created_at & updated_at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};