<?php

namespace Schedulin\Comments\Types;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Core\Json\JsonProperty;

/**
 * Which actions this comment's platform supports
 */
class ListCommentsResponseDataItemActions extends JsonSerializableType
{
    /**
     * @var bool $reply
     */
    #[JsonProperty('reply')]
    public bool $reply;

    /**
     * @var bool $like
     */
    #[JsonProperty('like')]
    public bool $like;

    /**
     * @var bool $hide
     */
    #[JsonProperty('hide')]
    public bool $hide;

    /**
     * @var bool $delete
     */
    #[JsonProperty('delete')]
    public bool $delete;

    /**
     * @param array{
     *   reply: bool,
     *   like: bool,
     *   hide: bool,
     *   delete: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->reply = $values['reply'];
        $this->like = $values['like'];
        $this->hide = $values['hide'];
        $this->delete = $values['delete'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
