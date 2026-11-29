<?php

namespace App\Events;

use App\Events\Event;
use App\Models\Wiki\WikiRevision;
use Illuminate\Queue\SerializesModels;

class WikiRevisionCreated extends Event
{
    use SerializesModels;

    /**
     * @var WikiRevision
     */
    public WikiRevision $revision;

    public function __construct(WikiRevision $revision)
    {
        $this->revision = $revision;
    }
}
