<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;

/**
 * No date restriction. Activity and event conditions only.
 */
class AllTimeTimeframe extends JsonSerializableType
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

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
