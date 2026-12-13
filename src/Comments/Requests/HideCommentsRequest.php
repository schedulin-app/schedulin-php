<?php

namespace Schedulin\Comments\Requests;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Core\Json\JsonProperty;

class HideCommentsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $hidden `false` unhides the comment. Defaults to `true`.
     */
    #[JsonProperty('hidden')]
    public ?bool $hidden;

    /**
     * @param array{
     *   hidden?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->hidden = $values['hidden'] ?? null;
    }
}
