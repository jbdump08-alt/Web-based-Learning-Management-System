<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_modules', function (Blueprint $table) {
            $table->dateTime('deadline_at')->nullable()->after('original_filename');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dateTime('deadline_at')->nullable()->after('question_text');
        });
    }

    public function down(): void
    {
        Schema::table('learning_modules', function (Blueprint $table) {
            $table->dropColumn('deadline_at');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('deadline_at');
        });
    }
};
