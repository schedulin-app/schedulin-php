<?php

namespace Schedulin\Analytics\Types;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Core\Json\JsonProperty;
use DateTime;
use Schedulin\Core\Types\Date;

class SnapshotsAnalyticsResponseDataItem extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $postId
     */
    #[JsonProperty('postId')]
    public string $postId;

    /**
     * @var string $socialAccountId
     */
    #[JsonProperty('socialAccountId')]
    public string $socialAccountId;

    /**
     * @var string $platform
     */
    #[JsonProperty('platform')]
    public string $platform;

    /**
     * @var DateTime $collectedAt
     */
    #[JsonProperty('collectedAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $collectedAt;

    /**
     * @var mixed $metrics
     */
    #[JsonProperty('metrics')]
    public mixed $metrics;

    /**
     * @param array{
     *   id: string,
     *   postId: string,
     *   socialAccountId: string,
     *   platform: string,
     *   collectedAt: DateTime,
     *   metrics?: mixed,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->postId = $values['postId'];
        $this->socialAccountId = $values['socialAccountId'];
        $this->platform = $values['platform'];
        $this->collectedAt = $values['collectedAt'];
        $this->metrics = $values['metrics'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
