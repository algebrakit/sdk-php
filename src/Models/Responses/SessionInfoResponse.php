<?php

namespace Algebrakit\SDK\Models\Responses;

use Algebrakit\SDK\Models\Shared\InteractionScoring;
use Algebrakit\SDK\Models\Shared\Penalties;

class SessionInfoResponse
{
    /**
     * @param array $elements The elements of the session, as arrays in the format of the API
     * @param array|null $tagDescriptions Descriptions of the skill tags, by tag id
     * @param bool|null $success Whether the request was successful
     * @param int|null $creationTimestamp When the session was created, as a Unix timestamp in seconds
     * @param InteractionScoring|null $scoring The scoring of the session
     * @param string|null $skillTaxonomyVersion Version of the Algebrakit skill taxonomy that the skill tags belong to, for example 'akit.skill-taxonomy.v2.0'
     * @param string|null $skillMapping Full id of the skill mapping that was applied to the skill tags, if any
     */
    public function __construct(
        public array $elements = [],
        public ?array $tagDescriptions = null,
        public ?bool $success = null,
        public ?int $creationTimestamp = null,
        public ?InteractionScoring $scoring = null,
        public ?string $skillTaxonomyVersion = null,
        public ?string $skillMapping = null
    ) {}

    public static function fromArray(array $data): self
    {
        $scoring = null;
        if (isset($data['scoring'])) {
            $scoring = new InteractionScoring(
                finished: $data['scoring']['finished'],
                marksTotal: $data['scoring']['marksTotal'],
                marksEarned: $data['scoring']['marksEarned'],
                penalties: isset($data['scoring']['penalties']) ? Penalties::fromArray($data['scoring']['penalties']) : null
            );
        }

        return new self(
            elements: $data['elements'] ?? [],
            tagDescriptions: $data['tagDescriptions'] ?? null,
            success: $data['success'] ?? null,
            creationTimestamp: $data['creationTimestamp'] ?? null,
            scoring: $scoring,
            skillTaxonomyVersion: $data['skillTaxonomyVersion'] ?? null,
            skillMapping: $data['skillMapping'] ?? null
        );
    }
}
