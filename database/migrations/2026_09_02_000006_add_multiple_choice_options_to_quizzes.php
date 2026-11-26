<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('choice_a')->nullable()->after('question_text');
            $table->string('choice_b')->nullable()->after('choice_a');
            $table->string('choice_c')->nullable()->after('choice_b');
            $table->string('choice_d')->nullable()->after('choice_c');
            $table->string('correct_choice', 1)->nullable()->after('choice_d');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn(['choice_a', 'choice_b', 'choice_c', 'choice_d', 'correct_choice']);
        });
    }
};