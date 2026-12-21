<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;

/**
 * The current calendar day (account timezone).
 */
class TodayTimeframe extends JsonSerializableType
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
