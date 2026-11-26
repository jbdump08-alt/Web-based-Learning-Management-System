<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('learning_modules')->where('type', 'beginner')->update(['type' => 'BASIC COMPETENCIES']);
        DB::table('learning_modules')->where('type', 'intermediate')->update(['type' => 'COMMON COMPETENCIES']);
        DB::table('learning_modules')->where('type', 'advanced')->update(['type' => 'CORE COMPETENCIES']);
    }

    public function down(): void
    {
        DB::table('learning_modules')->where('type', 'BASIC COMPETENCIES')->update(['type' => 'beginner']);
        DB::table('learning_modules')->where('type', 'COMMON COMPETENCIES')->update(['type' => 'intermediate']);
        DB::table('learning_modules')->where('type', 'CORE COMPETENCIES')->update(['type' => 'advanced']);
    }
};
