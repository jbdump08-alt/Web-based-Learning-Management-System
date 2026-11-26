<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const QUALIFICATIONS = [
        'BARISTA NC II',
        'BARTENDING NC II',
        'FOOD AND BEVERAGE SERVICES NC II',
    ];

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
                        ->get(['id', 'title', 'sort_order']);
                    $nextSortOrder = $sections->isEmpty() ? 0 : ((int) $sections->max('sort_order')) + 1;
                    $knownTitles = $sections->map(fn (object $section) => strtoupper(preg_replace('/\s+/', ' ', trim($section->title))));

                    foreach (self::QUALIFICATIONS as $title) {
                        if ($knownTitles->contains($title)) {
                            continue;
                        }

                        DB::table('instructor_course_editor_sections')->insert([
                            'instructor_id' => $instructor->id,
                            'title' => $title,
                            'sort_order' => $nextSortOrder++,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                });
        });
    }

    public function down(): void
    {
        // Qualification rows may own modules, so rollback preserves them.
    }
};
