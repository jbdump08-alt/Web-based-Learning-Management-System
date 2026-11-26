<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'learning_module_id',
        'requires_lessons',
        'is_published',
        'title',
        'module',
        'duration_minutes',
        'passing_score',
        'attempt_limit',
        'question_type',
        'question_text',
        'question_number',
        'choice_a',
        'choice_b',
        'choice_c',
        'choice_d',
        'correct_choice',
        'deadline_at',
        'is_locked',
    ];

    protected $casts = [
        'deadline_at' => 'datetime',
        'question_number' => 'integer',
        'attempt_limit' => 'integer',
        'is_locked' => 'boolean',
        'requires_lessons' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function learningModule(): BelongsTo
    {
        return $this->belongsTo(LearningModule::class);
    }

    public function module(): BelongsTo
    {
        return $this->learningModule();
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('sort_order');
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(
            LearningModuleTopic::class,
            'quiz_prerequisites',
            'quiz_id',
            'learning_module_topic_id',
        )->withTimestamps();
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
