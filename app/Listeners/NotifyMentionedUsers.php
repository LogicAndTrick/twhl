<?php

namespace App\Listeners;

use App\Events\UsersMentioned;
use App\Models\Accounts\UserNotification;

class NotifyMentionedUsers
{
    public function __construct()
    {
        //
    }

    public function handle(UsersMentioned $event): void
    {
        $ids = array_filter($event->userIds, fn($id) => $id !== $event->notifyingUserId);
        if (count($ids) === 0) return;
        UserNotification::AddMentionNotifications($ids, $event->articleType, $event->articleId, $event->postId);
    }
}
