<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningModule extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (LearningModule $module): void {
            $section = $module->courseEditorSection;
            $competencies = \App\Support\CourseCompetencies::forQualification($section?->title);

            if ($competencies === []) {
                return;
            }

            $definition = \App\Support\CourseCompetencies::find($section->title, $module->competency_key)
                ?? \App\Support\CourseCompetencies::defaultFor($section->title, $module->type);

            if ($definition) {
                $module->competency_key = $definition['key'];
                $module->type = 'COMPETENCY';
            }
        });
    }

    protected $fillable = [
        'user_id',
        'instructor_course_editor_section_id',
        'competency_key',
        'name',
        'type',
        'description',
        'content_type',
        'file_path',
        'original_filename',
        'deadline_at',
        'is_locked',
    ];

    protected $casts = [
        'deadline_at' => 'datetime',
        'is_locked' => 'boolean',
    ];

    public function getTypeLabelAttribute(): string
    {
        $competency = \App\Support\CourseCompetencies::find($this->courseEditorSection?->title, $this->competency_key);
        if ($competency) {
            return $competency['label'];
        }

        return match ($this->type) {
            'introduction' => 'INTRODUCTION',
            'beginner' => 'Competency 1',
            'intermediate' => 'Competency 2',
            'advanced' => 'Competency 3',
            'BASIC COMPETENCIES' => 'Competency 1',
            'COMMON COMPETENCIES' => 'Competency 2',
            'CORE COMPETENCIES' => 'Competency 3',
            'COMPETENCY' => 'COMPETENCY',
            default => $this->type,
        };
    }

    public function getCourseLevelAttribute(): string
    {
        $competency = \App\Support\CourseCompetencies::find($this->courseEditorSection?->title, $this->competency_key);

        if ($competency) {
            return $competency['level'];
        }

        return match ($this->type) {
            'introduction', 'INTRODUCTION' => 'introduction',
            'beginner', 'BASIC COMPETENCIES' => 'basic',
            'intermediate', 'COMMON COMPETENCIES' => 'common',
            'advanced', 'CORE COMPETENCIES' => 'core',
            default => 'basic',
        };
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function courseEditorSection(): BelongsTo
    {
        return $this->belongsTo(InstructorCourseEditorSection::class, 'instructor_course_editor_section_id');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(LearningModuleTopic::class)->orderBy('sort_order');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }
}
