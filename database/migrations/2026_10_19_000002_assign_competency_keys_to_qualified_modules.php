<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TYPE_TO_KEY = [
        'BARISTANCII' => [
            'BASIC COMPETENCIES' => 'prepare-espresso',
            'COMMON COMPETENCIES' => 'prepare-coffee-beverages',
            'CORE COMPETENCIES' => 'maintain-machine-equipment',
        ],
        'BARTENDINGNCII' => [
            'INTRODUCTION' => 'clean-bar-area',
            'BASIC COMPETENCIES' => 'operate-bar',
            'COMMON COMPETENCIES' => 'prepare-mix-cocktails',
            'CORE COMPETENCIES' => 'provide-wine-service',
        ],
    ];

    public function up(): void
    {
        $sections = DB::table('instructor_course_editor_sections')->get(['id', 'title']);

        foreach ($sections as $section) {
            $qualification = strtoupper(preg_replace('/\s+/', '', $section->title));
            if (! isset(self::TYPE_TO_KEY[$qualification])) {
                continue;
            }

            foreach (self::TYPE_TO_KEY[$qualification] as $type => $key) {
                DB::table('learning_modules')
                    ->where('instructor_course_editor_section_id', $section->id)
                    ->where('type', $type)
                    ->whereNull('competency_key')
                    ->update(['competency_key' => $key]);
            }
        }
    }

    public function down(): void
    {
        DB::table('learning_modules')
            ->whereIn('competency_key', array_merge(...array_map('array_values', self::TYPE_TO_KEY)))
            ->update(['competency_key' => null]);
    }
};
