<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewCommentSubmitted extends Notification
{
    use Queueable;

    public function __construct(public Comment $comment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_comment',
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post_id,
            'post_title' => $this->comment->post?->title,
            'author_name' => $this->comment->user?->name ?? $this->comment->name,
            'author_email' => $this->comment->user?->email ?? $this->comment->email,
            'content' => $this->comment->content,
            'status' => $this->comment->status,
            'admin_url' => url('/admin/comments/' . $this->comment->id),
        ];
    }
}
