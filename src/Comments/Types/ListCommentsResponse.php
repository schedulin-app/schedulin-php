<?php

namespace Schedulin\Comments\Types;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Core\Json\JsonProperty;
use Schedulin\Core\Types\ArrayType;

class ListCommentsResponse extends JsonSerializableType
{
    /**
     * @var array<ListCommentsResponseDataItem> $data
     */
    #[JsonProperty('data'), ArrayType([ListCommentsResponseDataItem::class])]
    public array $data;

    /**
     * @var ?string $nextCursor Pass as `cursor` for the next page; null on the last page
     */
    #[JsonProperty('nextCursor')]
    public ?string $nextCursor;

    /**
     * @var bool $hasMore
     */
    #[JsonProperty('hasMore')]
    public bool $hasMore;

    /**
     * @param array{
     *   data: array<ListCommentsResponseDataItem>,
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
