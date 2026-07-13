<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->enum('specialization', ['Pilates', 'Personal Training', 'Special Population']);
            $table->unsignedTinyInteger('experience_years')->nullable();
            $table->text('bio')->nullable();
            $table->decimal('rating', 2, 1)->nullable();
            $table->unsignedInteger('total_clients')->default(0);
            $table->string('color')->nullable(); // used for UI badge accent
            $table->json('certifications')->nullable();
            $table->json('available_slots')->nullable(); // e.g. ["09:00","10:15","17:00"]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainers');
    }
};
