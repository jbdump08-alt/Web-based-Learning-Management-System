<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningModuleTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'learning_module_id',
        'title',
        'type',
        'content_type',
        'content',
        'lesson_text',
        'lesson_pdf_path',
        'lesson_pdf_filename',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function learningModule(): BelongsTo
    {
        return $this->belongsTo(LearningModule::class);
    }
}
