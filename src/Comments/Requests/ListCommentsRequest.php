<?php

namespace Schedulin\Comments\Requests;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Comments\Types\ListCommentsRequestPlatformsItem;
use Schedulin\Comments\Types\ListCommentsRequestTriageStatus;

class ListCommentsRequest extends JsonSerializableType
{
    /**
     * @var ?array<string> $socialAccountIds
     */
    public ?array $socialAccountIds;

    /**
     * @var ?array<value-of<ListCommentsRequestPlatformsItem>> $platforms
     */
    public ?array $platforms;

    /**
     * @var ?string $postId
     */
    public ?string $postId;

    /**
     * @var ?bool $needsReply
     */
    public ?bool $needsReply;

    /**
     * @var ?bool $unread
     */
    public ?bool $unread;

    /**
     * @var ?value-of<ListCommentsRequestTriageStatus> $triageStatus
     */
    public ?string $triageStatus;

    /**
     * @var ?string $since
     */
    public ?string $since;

    /**
     * @var ?string $cursor
     */
    public ?string $cursor;

    /**
     * @var ?int $limit
     */
    public ?int $limit;

    /**
     * @param array{
     *   socialAccountIds?: ?array<string>,
     *   platforms?: ?array<value-of<ListCommentsRequestPlatformsItem>>,
     *   postId?: ?string,
     *   needsReply?: ?bool,
     *   unread?: ?bool,
     *   triageStatus?: ?value-of<ListCommentsRequestTriageStatus>,
     *   since?: ?string,
     *   cursor?: ?string,
     *   limit?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->socialAccountIds = $values['socialAccountIds'] ?? null;
        $this->platforms = $values['platforms'] ?? null;
        $this->postId = $values['postId'] ?? null;
        $this->needsReply = $values['needsReply'] ?? null;
        $this->unread = $values['unread'] ?? null;
        $this->triageStatus = $values['triageStatus'] ?? null;
        $this->since = $values['since'] ?? null;
        $this->cursor = $values['cursor'] ?? null;
        $this->limit = $values['limit'] ?? null;
    }
}
