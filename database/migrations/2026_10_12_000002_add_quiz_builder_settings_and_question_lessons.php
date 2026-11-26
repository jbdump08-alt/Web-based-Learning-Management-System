<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->unsignedTinyInteger('attempt_limit')->default(5);
        });

        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->foreignId('linked_topic_id')
                ->nullable()
                ->constrained('learning_module_topics')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('linked_topic_id');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('attempt_limit');
        });
    }
};
