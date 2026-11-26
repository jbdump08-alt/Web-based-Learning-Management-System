<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InstructorCourseEditorSection extends Model
{
    protected $fillable = [
        'instructor_id',
        'title',
        'sort_order',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function learningModules(): HasMany
    {
        return $this->hasMany(LearningModule::class, 'instructor_course_editor_section_id');
    }
}
