<?php

namespace App\Events;

use App\Events\Event;
use App\Models\Comments\Comment;
use Illuminate\Queue\SerializesModels;

class CommentCreated extends Event
{
    use SerializesModels;

    public Comment $comment;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }
}
