<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_module_topics', function (Blueprint $table) {
            $table->string('content_type')->default('pdf')->after('type');
            $table->longText('content')->nullable()->after('content_type');
        });
    }

    public function down(): void
    {
        Schema::table('learning_module_topics', function (Blueprint $table) {
            $table->dropColumn(['content_type', 'content']);
        });
    }
};
