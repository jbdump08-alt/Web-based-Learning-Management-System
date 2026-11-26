<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public function log(User $user, string $action, ?Model $subject = null, array $meta = []): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => $user->id,
            'role' => $user->role,
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'meta' => $meta ?: null,
        ]);
    }
}
