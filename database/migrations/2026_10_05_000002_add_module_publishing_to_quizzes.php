<?php

use App\Models\Quiz;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->foreignId('learning_module_id')
                ->nullable()
                ->after('user_id')
                ->constrained('learning_modules')
                ->nullOnDelete();
            $table->boolean('requires_lessons')->default(true)->after('learning_module_id');
            $table->boolean('is_published')->default(false)->after('requires_lessons');
        });

        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('quizzes')->cascadeOnDelete();
            $table->string('type');
            $table->text('prompt');
            $table->json('options')->nullable();
            $table->string('correct_answer', 255);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['quiz_id', 'sort_order']);
        });

        Quiz::query()->orderBy('id')->chunkById(100, function ($quizzes): void {
            foreach ($quizzes as $quiz) {
                if (! $quiz->question_text || ! $quiz->question_type) {
                    continue;
                }

                $options = array_values(array_filter([
                    $quiz->choice_a,
                    $quiz->choice_b,
                    $quiz->choice_c,
                    $quiz->choice_d,
                ], fn ($option) => $option !== null && $option !== ''));

                $correctAnswer = $quiz->question_type === 'identification'
                    ? $quiz->correct_choice
                    : ($quiz->{'choice_' . strtolower((string) $quiz->correct_choice)} ?? '');

                if (! $correctAnswer) {
                    continue;
                }

                DB::table('quiz_questions')->insert([
                    'quiz_id' => $quiz->id,
                    'type' => $quiz->question_type === 'identification' ? 'identification' : 'multiple_choice',
                    'prompt' => $quiz->question_text,
                    'options' => $quiz->question_type === 'identification' ? null : json_encode($options),
                    'correct_answer' => $correctAnswer,
                    'sort_order' => $quiz->question_number ?? 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('learning_module_id');
            $table->dropColumn(['requires_lessons', 'is_published']);
        });
    }
};
