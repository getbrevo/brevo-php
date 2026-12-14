<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * anniversary only. Required with before_the_date and after_the_date, not used with same_day.
 */
class ValidateWorkflowRequestTriggersItemOffset extends JsonSerializableType
{
    /**
     * @var int $duration How many units before or after the date
     */
    #[JsonProperty('duration')]
    public int $duration;

    /**
     * @var value-of<ValidateWorkflowRequestTriggersItemOffsetUnit> $unit Unit of duration
     */
    #[JsonProperty('unit')]
    public string $unit;

    /**
     * @param array{
     *   duration: int,
     *   unit: value-of<ValidateWorkflowRequestTriggersItemOffsetUnit>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->duration = $values['duration'];
        $this->unit = $values['unit'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
