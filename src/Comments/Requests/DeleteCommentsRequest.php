<?php

namespace Schedulin\Comments\Requests;

use Schedulin\Core\Json\JsonSerializableType;

class DeleteCommentsRequest extends JsonSerializableType
{
    /**
     * @param array{
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        unset($values);
    }
}
