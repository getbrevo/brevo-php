<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * `fromDaysAgo` must be greater than `toDaysAgo`.
 */
class BetweenDaysAgoTimeframe extends JsonSerializableType
{
    /**
     * @var int $fromDaysAgo
     */
    #[JsonProperty('fromDaysAgo')]
    public int $fromDaysAgo;

    /**
     * @var int $toDaysAgo
     */
    #[JsonProperty('toDaysAgo')]
    public int $toDaysAgo;

    /**
     * @param array{
     *   fromDaysAgo: int,
     *   toDaysAgo: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->fromDaysAgo = $values['fromDaysAgo'];
        $this->toDaysAgo = $values['toDaysAgo'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
