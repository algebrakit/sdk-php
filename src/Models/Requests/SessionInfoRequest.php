<?php

namespace Algebrakit\SDK\Models\Requests;

use JsonSerializable;

class SessionInfoRequest implements JsonSerializable
{
    /**
     * @param string $sessionId The session
     * @param bool|null $withDerivations Include the worked solution of each interaction, step by step. Default: true
     * @param bool|null $withEvents Include the events (evaluations, hints, etc.) of each interaction. Default: true
     * @param bool|null $withEventAnnotations Include the annotations of each event, such as the student's input and the feedback. Default: true
     * @param bool|null $withTags Include skill tags. Default: true
     * @param bool|null $withTagDescriptions Include descriptions of the skill tags. Defaults to the value of $withTags
     * @param bool|null $withScoring Include the scoring. Default: true
     * @param string|null $skillMapping Translate the skill tags with a skill mapping defined for your account, for example 'skill-map' or 'skill-map.v3'. Can't be combined with $skillTaxonomyVersion
     * @param string|null $skillTaxonomyVersion Return the skill tags in this major version of the Algebrakit skill taxonomy, for example 'akit.skill-taxonomy.v1'. Can't be combined with $skillMapping
     */
    public function __construct(
        public string $sessionId,
        public ?bool $withDerivations = null,
        public ?bool $withEvents = null,
        public ?bool $withEventAnnotations = null,
        public ?bool $withTags = null,
        public ?bool $withTagDescriptions = null,
        public ?bool $withScoring = null,
        public ?string $skillMapping = null,
        public ?string $skillTaxonomyVersion = null
    ) {}

    public function jsonSerialize(): array
    {
        // Options that aren't set are left out, so that the API uses its defaults
        return array_filter([
            'sessionId' => $this->sessionId,
            'withDerivations' => $this->withDerivations,
            'withEvents' => $this->withEvents,
            'withEventAnnotations' => $this->withEventAnnotations,
            'withTags' => $this->withTags,
            'withTagDescriptions' => $this->withTagDescriptions,
            'withScoring' => $this->withScoring,
            'skillMapping' => $this->skillMapping,
            'skillTaxonomyVersion' => $this->skillTaxonomyVersion,
        ], fn ($value) => $value !== null);
    }
}
