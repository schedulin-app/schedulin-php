<?php

namespace Schedulin\Comments\Requests;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Core\Json\JsonProperty;

class LikeCommentsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $liked `false` removes the like. Defaults to `true`.
     */
    #[JsonProperty('liked')]
    public ?bool $liked;

    /**
     * @param array{
     *   liked?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->liked = $values['liked'] ?? null;
    }
}
