<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class DateInTimeframeFilter extends JsonSerializableType
{
    /**
     * @var 'date' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var 'inTimeframe' $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var DateTimeframe $timeframe
     */
    #[JsonProperty('timeframe')]
    public DateTimeframe $timeframe;

    /**
     * @param array{
     *   type: 'date',
     *   operator: 'inTimeframe',
     *   timeframe: DateTimeframe,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->operator = $values['operator'];
        $this->timeframe = $values['timeframe'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
