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
        Schema::create('study_sessions', function (Blueprint $table) {
            $table->id();

            // The specific course being booked
            $table->foreignId('course_id')->constrained()->onDelete('cascade');

            // The student booking the session (points to users table)
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');

            // The teacher giving the session (points to users table)
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');

            $table->date('date');

            // Status: 'new' (default), 'accp' (accepted), 'rej' (rejected)
            $table->string('status')->default('new');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_sessions');
    }
};
