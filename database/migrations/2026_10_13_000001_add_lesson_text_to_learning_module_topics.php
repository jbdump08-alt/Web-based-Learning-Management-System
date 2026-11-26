<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_module_topics', function (Blueprint $table) {
            $table->longText('lesson_text')->nullable()->after('content');
        });
    }

    public function down(): void
    {
        Schema::table('learning_module_topics', function (Blueprint $table) {
            $table->dropColumn('lesson_text');
        });
    }
};
