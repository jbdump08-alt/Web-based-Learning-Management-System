<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_module_topics', function (Blueprint $table) {
            $table->string('lesson_pdf_path')->nullable()->after('lesson_text');
            $table->string('lesson_pdf_filename')->nullable()->after('lesson_pdf_path');
        });
    }

    public function down(): void
    {
        Schema::table('learning_module_topics', function (Blueprint $table) {
            $table->dropColumn(['lesson_pdf_path', 'lesson_pdf_filename']);
        });
    }
};
