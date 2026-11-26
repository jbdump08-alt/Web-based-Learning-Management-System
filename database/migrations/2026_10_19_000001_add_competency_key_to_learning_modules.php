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
            $table->string('competency_key', 80)->nullable()->after('instructor_course_editor_section_id');
        });

        $foodBeverageSectionIds = DB::table('instructor_course_editor_sections')
            ->get(['id', 'title'])
            ->filter(fn ($section) => str_contains(strtoupper(preg_replace('/\s+/', '', $section->title)), 'FOODANDBEVERAGE'))
            ->pluck('id');

        if ($foodBeverageSectionIds->isNotEmpty()) {
            DB::table('learning_modules')
                ->whereIn('instructor_course_editor_section_id', $foodBeverageSectionIds)
                ->whereIn('type', ['CORE COMPETENCIES', 'advanced'])
                ->update(['competency_key' => 'prepare-dining-area']);
        }
    }

    public function down(): void
    {
        Schema::table('learning_modules', function (Blueprint $table) {
            $table->dropColumn('competency_key');
        });
    }
};
