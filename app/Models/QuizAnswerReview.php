<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAnswerReview extends Model
{
    protected $fillable = [
        'quiz_question_id',
        'instructor_id',
        'accepted_answer',
        'affected_attempts',
        'undone_at',
    ];

    protected $casts = [
        'affected_attempts' => 'integer',
        'undone_at' => 'datetime',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class, 'quiz_question_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}
