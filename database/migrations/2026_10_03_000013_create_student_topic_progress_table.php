<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('student_topic_progress')) {
            $indexNames = collect(Schema::getIndexes('student_topic_progress'))->pluck('name');

            Schema::table('student_topic_progress', function (Blueprint $table) use ($indexNames): void {
                if (! $indexNames->contains('student_topic_progress_student_topic_unique')) {
                    $table->unique(
                        ['student_id', 'learning_module_topic_id'],
                        'student_topic_progress_student_topic_unique',
                    );
                }

                if (! $indexNames->contains('student_topic_progress_student_module_index')) {
                    $table->index(
                        ['student_id', 'learning_module_id'],
                        'student_topic_progress_student_module_index',
                    );
                }
            });

            return;
        }

        Schema::create('student_topic_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('learning_module_id')->constrained()->cascadeOnDelete();
            $table->foreignId('learning_module_topic_id')->constrained()->cascadeOnDelete();
            $table->timestamp('opened_at');
            $table->timestamps();

            $table->unique(
                ['student_id', 'learning_module_topic_id'],
                'student_topic_progress_student_topic_unique',
            );
            $table->index(
                ['student_id', 'learning_module_id'],
                'student_topic_progress_student_module_index',
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_topic_progress');
    }
};