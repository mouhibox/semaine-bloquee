<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Main table
        Schema::create('blocked_weeks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Active teachers pivot
        Schema::create('blocked_week_active_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blocked_week_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // Reserve teachers pivot with priority
        Schema::create('blocked_week_reserve_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blocked_week_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->integer('priority')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_week_reserve_teachers');
        Schema::dropIfExists('blocked_week_active_teachers');
        Schema::dropIfExists('blocked_weeks');
    }
};
