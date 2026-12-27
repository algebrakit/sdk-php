<?php

namespace Algebrakit\SDK\Models\Requests;

use JsonSerializable;

class SessionScoreRequest implements JsonSerializable
{
    /**
     * @param string $sessionId The session
     * @param bool $lockSession Lock the session, so that the student can't change it anymore
     * @param bool|null $withEvents Include the events (evaluations, hints, etc.) of each interaction. Default: true
     * @param bool|null $withEventAnnotations Include the annotations of each event, such as the student's input and the feedback. Default: true
     * @param bool|null $withTags Include skill tags. Default: true
     * @param bool|null $withTagDescriptions Include descriptions of the skill tags. Defaults to the value of $withTags
     */
    public function __construct(
        public string $sessionId,
        public bool $lockSession = false,
        public ?bool $withEvents = null,
        public ?bool $withEventAnnotations = null,
        public ?bool $withTags = null,
        public ?bool $withTagDescriptions = null
    ) {}

    public function jsonSerialize(): array
    {
        // Options that aren't set are left out, so that the API uses its defaults
        return array_filter([
            'sessionId' => $this->sessionId,
            'lockSession' => $this->lockSession,
            'withEvents' => $this->withEvents,
            'withEventAnnotations' => $this->withEventAnnotations,
            'withTags' => $this->withTags,
            'withTagDescriptions' => $this->withTagDescriptions,
        ], fn ($value) => $value !== null);
    }
}
