<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'is_approved',
        'is_rejected',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_approved' => 'boolean',
            'is_rejected' => 'boolean',
        ];
    }

    public function taughtModules(): HasMany
    {
        return $this->hasMany(LearningModule::class, 'user_id');
    }

    public function instructorBatches(): HasMany
    {
        return $this->hasMany(InstructorBatch::class, 'instructor_id');
    }

    public function instructorBatchesForStudent(): BelongsToMany
    {
        return $this->belongsToMany(InstructorBatch::class, 'instructor_batch_students', 'student_id', 'instructor_batch_id')
            ->withTimestamps();
    }
}
