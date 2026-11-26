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
        Schema::create('quiz_prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('quizzes')->cascadeOnDelete();
            $table->foreignId('learning_module_topic_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['quiz_id', 'learning_module_topic_id'], 'quiz_prerequisites_unique');
        });

        Quiz::query()
            ->where('requires_lessons', true)
            ->whereNotNull('learning_module_id')
            ->each(function (Quiz $quiz): void {
                $topicIds = DB::table('learning_module_topics')
                    ->where('learning_module_id', $quiz->learning_module_id)
                    ->where('type', '!=', 'quiz')
                    ->pluck('id');

                foreach ($topicIds as $topicId) {
                    DB::table('quiz_prerequisites')->insert([
                        'quiz_id' => $quiz->id,
                        'learning_module_topic_id' => $topicId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_prerequisites');
    }
};
