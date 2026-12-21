<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Inclusive; `min` must be lower than `max`.
 */
class NumberBetweenFilter extends JsonSerializableType
{
    /**
     * @var 'number' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var 'between' $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var float $min
     */
    #[JsonProperty('min')]
    public float $min;

    /**
     * @var float $max
     */
    #[JsonProperty('max')]
    public float $max;

    /**
     * @param array{
     *   type: 'number',
     *   operator: 'between',
     *   min: float,
     *   max: float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->operator = $values['operator'];
        $this->min = $values['min'];
        $this->max = $values['max'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
