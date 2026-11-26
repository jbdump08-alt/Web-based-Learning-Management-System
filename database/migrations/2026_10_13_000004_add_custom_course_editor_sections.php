<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('instructor_course_editor_sections')) {
            Schema::create('instructor_course_editor_sections', function (Blueprint $table) {
                $table->id();
                $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
                $table->string('title', 80);
                $table->unsignedInteger('sort_order');
                $table->timestamps();
            });
        }

        if (! Schema::hasIndex('instructor_course_editor_sections', 'instructor_course_sections_owner_order_unique')) {
            Schema::table('instructor_course_editor_sections', function (Blueprint $table) {
                $table->unique(['instructor_id', 'sort_order'], 'instructor_course_sections_owner_order_unique');
            });
        }

        if (! Schema::hasColumn('learning_modules', 'instructor_course_editor_section_id')) {
            Schema::table('learning_modules', function (Blueprint $table) {
                $table->foreignId('instructor_course_editor_section_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('instructor_course_editor_sections')
                    ->nullOnDelete();
            });
        }

        foreach (DB::table('instructor_course_editor_settings')->select(['id', 'instructor_id', 'section_labels'])->get() as $setting) {
            $labels = json_decode($setting->section_labels, true);
            $introBars = is_array($labels) ? ($labels['intro_bars'] ?? []) : [];

            foreach (array_values(array_filter($introBars, fn ($title) => is_string($title) && trim($title) !== '')) as $index => $title) {
                DB::table('instructor_course_editor_sections')->updateOrInsert(
                    ['instructor_id' => $setting->instructor_id, 'sort_order' => $index],
                    ['title' => mb_substr(trim($title), 0, 80), 'updated_at' => now(), 'created_at' => now()],
                );
            }

            if (is_array($labels) && array_key_exists('intro_bars', $labels)) {
                unset($labels['intro_bars']);
                DB::table('instructor_course_editor_settings')
                    ->where('id', $setting->id)
                    ->update(['section_labels' => json_encode($labels)]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('learning_modules', 'instructor_course_editor_section_id')) {
            Schema::table('learning_modules', function (Blueprint $table) {
                $table->dropConstrainedForeignId('instructor_course_editor_section_id');
            });
        }

        Schema::dropIfExists('instructor_course_editor_sections');
    }
};
