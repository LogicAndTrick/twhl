<?php

namespace App\Events;

use App\Models\Wiki\WikiObject;
use App\Models\Wiki\WikiRevision;
use Illuminate\Queue\SerializesModels;

class WikiTitleRenamed
{
    use SerializesModels;

    /**
     * @var string
     */
    public string $originalTitle;

    /**
     * @var WikiObject
     */
    public WikiObject $object;

    /**
     * @var WikiRevision
     */
    public WikiRevision $revision;

    /**
     * Create a new event instance.
     */
    public function __construct(string $originalTitle, WikiObject $object, WikiRevision $revision)
    {
        $this->originalTitle = $originalTitle;
        $this->object = $object;
        $this->revision = $revision;
    }
}
