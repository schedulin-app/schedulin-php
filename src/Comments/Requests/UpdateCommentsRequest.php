<?php

namespace Schedulin\Comments\Requests;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Core\Json\JsonProperty;
use Schedulin\Comments\Types\UpdateCommentsRequestTriageStatus;

class UpdateCommentsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $read Mark the comment read or unread
     */
    #[JsonProperty('read')]
    public ?bool $read;

    /**
     * @var ?value-of<UpdateCommentsRequestTriageStatus> $triageStatus Set the comment's inbox status, e.g. DONE once handled
     */
    #[JsonProperty('triageStatus')]
    public ?string $triageStatus;

    /**
     * @param array{
     *   read?: ?bool,
     *   triageStatus?: ?value-of<UpdateCommentsRequestTriageStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->read = $values['read'] ?? null;
        $this->triageStatus = $values['triageStatus'] ?? null;
    }
}
