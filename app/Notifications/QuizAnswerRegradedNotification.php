<?php

namespace App\Notifications;

use App\Models\QuizAttempt;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuizAnswerRegradedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly QuizAttempt $attempt)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'quiz_answer_regraded',
            'quiz_title' => $this->attempt->quiz->title,
            'percentage' => $this->attempt->percentage,
            'passed' => $this->attempt->passed,
        ];
    }
}
