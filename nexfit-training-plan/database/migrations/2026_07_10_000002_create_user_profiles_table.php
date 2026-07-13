<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('fitness_level')->default('fundamentals'); // fundamentals | mid-level | advanced
            $table->string('exercise_experience')->nullable();
            $table->json('special_populations')->nullable(); // pregnancy, senior, pwd, medical_condition
            $table->json('goals')->nullable(); // fitness_goals
            $table->json('schedule_preference')->nullable();
            $table->text('medical_conditions')->nullable();
            $table->json('profile_data')->nullable(); // full raw snapshot, mirrors legacy behaviour
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
