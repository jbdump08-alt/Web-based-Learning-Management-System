<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_modules', function (Blueprint $table) {
            $table->boolean('is_locked')->default(false)->after('deadline_at');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->boolean('is_locked')->default(false)->after('deadline_at');
        });
    }

    public function down(): void
    {
        Schema::table('learning_modules', function (Blueprint $table) {
            $table->dropColumn('is_locked');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('is_locked');
        });
    }
};