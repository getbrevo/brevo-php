<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class EventPropertyFilterNumber extends JsonSerializableType
{
    /**
     * @var value-of<NumberCompareOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var ?float $value
     */
    #[JsonProperty('value')]
    public ?float $value;

    /**
     * @var ?float $min
     */
    #[JsonProperty('min')]
    public ?float $min;

    /**
     * @var ?float $max
     */
    #[JsonProperty('max')]
    public ?float $max;

    /**
     * @param array{
     *   operator: value-of<NumberCompareOperator>,
     *   value?: ?float,
     *   min?: ?float,
     *   max?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->operator = $values['operator'];
        $this->value = $values['value'] ?? null;
        $this->min = $values['min'] ?? null;
        $this->max = $values['max'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
