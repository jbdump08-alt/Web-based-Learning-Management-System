<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            DB::table('users')
                ->where('role', 'instructor')
                ->orderBy('id')
                ->get(['id'])
                ->each(function (object $instructor): void {
                    $sections = DB::table('instructor_course_editor_sections')
                        ->where('instructor_id', $instructor->id)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get();
                    $baristaSection = $sections->first(function (object $section): bool {
                        return strtoupper(preg_replace('/\s+/', '', trim($section->title))) === 'BARISTANCII';
                    });

                    if (! $baristaSection) {
                        $baristaSectionId = DB::table('instructor_course_editor_sections')->insertGetId([
                            'instructor_id' => $instructor->id,
                            'title' => 'BARISTA NC II',
                            'sort_order' => $sections->isEmpty() ? 0 : ((int) $sections->max('sort_order')) + 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $baristaSectionId = $baristaSection->id;
                    }

                    DB::table('learning_modules')
                        ->where('user_id', $instructor->id)
                        ->whereNull('instructor_course_editor_section_id')
                        ->update(['instructor_course_editor_section_id' => $baristaSectionId]);
                });
        });
    }

    public function down(): void
    {
        // Existing qualification assignments are intentionally preserved on rollback.
    }
};
