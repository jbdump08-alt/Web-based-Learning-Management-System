<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_modules', function (Blueprint $table) {
            $table->string('content_type')->default('pdf')->after('description');
            $table->string('file_path')->nullable()->change();
            $table->string('original_filename')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('learning_modules')
            ->whereNull('file_path')
            ->update(['file_path' => '', 'original_filename' => '']);

        Schema::table('learning_modules', function (Blueprint $table) {
            $table->dropColumn('content_type');
            $table->string('file_path')->nullable(false)->change();
            $table->string('original_filename')->nullable(false)->change();
        });
    }
};
