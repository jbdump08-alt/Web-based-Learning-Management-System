<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructor_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 100);
            $table->timestamps();
            $table->unique(['instructor_id', 'name']);
        });

        Schema::create('instructor_batch_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_batch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['instructor_batch_id', 'student_id']);
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->json('answers')->nullable();
        });

        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->json('accepted_answers')->nullable();
        });

        Schema::create('quiz_answer_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->string('accepted_answer', 255);
            $table->unsignedInteger('affected_attempts')->default(0);
            $table->timestamp('undone_at')->nullable();
            $table->timestamps();
            $table->index(['quiz_question_id', 'undone_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_answer_reviews');

        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->dropColumn('accepted_answers');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropColumn('answers');
        });

        Schema::dropIfExists('instructor_batch_students');
        Schema::dropIfExists('instructor_batches');
    }
};
