<?php

namespace App\Listeners;

use App\Events\MessageCreated;

class NotifyMessageThreadUsers
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  MessageCreated  $event
     * @return void
     */
    public function handle(MessageCreated $event): void
    {
        //
    }
}
