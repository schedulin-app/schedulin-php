<?php

namespace Schedulin\Analytics\Requests;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Analytics\Types\SnapshotsAnalyticsRequestPlatformsItem;

class SnapshotsAnalyticsRequest extends JsonSerializableType
{
    /**
     * @var ?string $collectedAfter
     */
    public ?string $collectedAfter;

    /**
     * @var ?string $cursor
     */
    public ?string $cursor;

    /**
     * @var ?int $limit
     */
    public ?int $limit;

    /**
     * @var ?array<value-of<SnapshotsAnalyticsRequestPlatformsItem>> $platforms
     */
    public ?array $platforms;

    /**
     * @var ?array<string> $socialAccountIds
     */
    public ?array $socialAccountIds;

    /**
     * @param array{
     *   collectedAfter?: ?string,
     *   cursor?: ?string,
     *   limit?: ?int,
     *   platforms?: ?array<value-of<SnapshotsAnalyticsRequestPlatformsItem>>,
     *   socialAccountIds?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->collectedAfter = $values['collectedAfter'] ?? null;
        $this->cursor = $values['cursor'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->platforms = $values['platforms'] ?? null;
        $this->socialAccountIds = $values['socialAccountIds'] ?? null;
    }
}
