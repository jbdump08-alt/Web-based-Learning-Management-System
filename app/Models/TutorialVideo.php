<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorialVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'duration_minutes',
        'description',
        'youtube_url',
        'user_id',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
