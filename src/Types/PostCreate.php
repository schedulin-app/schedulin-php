<?php

namespace Schedulin\Types;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Core\Json\JsonProperty;
use DateTime;
use Schedulin\Core\Types\Date;
use Schedulin\Core\Types\ArrayType;

class PostCreate extends JsonSerializableType
{
    /**
     * @var string $caption
     */
    #[JsonProperty('caption')]
    public string $caption;

    /**
     * @var ?string $title
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?DateTime $scheduledAt
     */
    #[JsonProperty('scheduledAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $scheduledAt;

    /**
     * @var string $socialAccountId
     */
    #[JsonProperty('socialAccountId')]
    public string $socialAccountId;

    /**
     * @var ?array<PostCreateMediaItem> $media
     */
    #[JsonProperty('media'), ArrayType([PostCreateMediaItem::class])]
    public ?array $media;

    /**
     * @var ?PostCreateThumbnail $thumbnail Cover image for the post's first video (an image URL or stored library image), used when that video has no `media[].thumbnail_url`. Honoured by YouTube (custom thumbnail) and Instagram (Reel cover). TikTok can't take a cover image through its API (the post publishes with a warning); use `media[].thumbnail_timestamp_ms` to pick a frame instead.
     */
    #[JsonProperty('thumbnail')]
    public ?PostCreateThumbnail $thumbnail;

    /**
     * @var ?array<string, mixed> $platformConfiguration Platform-specific settings (see GET /v0/platforms). The caption is the top-level `caption`: `platformConfiguration.caption` is rejected (400).
     */
    #[JsonProperty('platformConfiguration'), ArrayType(['string' => 'mixed'])]
    public ?array $platformConfiguration;

    /**
     * @var ?array<string> $tagIds
     */
    #[JsonProperty('tagIds'), ArrayType(['string'])]
    public ?array $tagIds;

    /**
     * @var ?value-of<PostCreateAction> $action
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @var ?array<PostCreatePartsItem> $parts
     */
    #[JsonProperty('parts'), ArrayType([PostCreatePartsItem::class])]
    public ?array $parts;

    /**
     * @param array{
     *   caption: string,
     *   socialAccountId: string,
     *   title?: ?string,
     *   scheduledAt?: ?DateTime,
     *   media?: ?array<PostCreateMediaItem>,
     *   thumbnail?: ?PostCreateThumbnail,
     *   platformConfiguration?: ?array<string, mixed>,
     *   tagIds?: ?array<string>,
     *   action?: ?value-of<PostCreateAction>,
     *   parts?: ?array<PostCreatePartsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->caption = $values['caption'];
        $this->title = $values['title'] ?? null;
        $this->scheduledAt = $values['scheduledAt'] ?? null;
        $this->socialAccountId = $values['socialAccountId'];
        $this->media = $values['media'] ?? null;
        $this->thumbnail = $values['thumbnail'] ?? null;
        $this->platformConfiguration = $values['platformConfiguration'] ?? null;
        $this->tagIds = $values['tagIds'] ?? null;
        $this->action = $values['action'] ?? null;
        $this->parts = $values['parts'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
