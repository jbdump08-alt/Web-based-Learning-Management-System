<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstructorCourseEditorSetting extends Model
{
    protected $fillable = [
        'instructor_id',
        'section_labels',
    ];

    protected $casts = [
        'section_labels' => 'array',
    ];
}
