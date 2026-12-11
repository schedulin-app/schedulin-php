<?php

namespace Schedulin\Analytics\Types;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Core\Json\JsonProperty;
use Schedulin\Core\Types\ArrayType;

class SnapshotsAnalyticsResponse extends JsonSerializableType
{
    /**
     * @var array<SnapshotsAnalyticsResponseDataItem> $data
     */
    #[JsonProperty('data'), ArrayType([SnapshotsAnalyticsResponseDataItem::class])]
    public array $data;

    /**
     * @var ?string $nextCursor Pass as `cursor` to get the snapshots after this page. Save it between syncs: calling again later with it returns only snapshots collected since. Null only when nothing has been returned yet.
     */
    #[JsonProperty('nextCursor')]
    public ?string $nextCursor;

    /**
     * @var bool $hasMore True when more snapshots are ready now; keep paging
     */
    #[JsonProperty('hasMore')]
    public bool $hasMore;

    /**
     * @param array{
     *   data: array<SnapshotsAnalyticsResponseDataItem>,
     *   hasMore: bool,
     *   nextCursor?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->data = $values['data'];
        $this->nextCursor = $values['nextCursor'] ?? null;
        $this->hasMore = $values['hasMore'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
