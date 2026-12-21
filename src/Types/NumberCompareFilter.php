<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class NumberCompareFilter extends JsonSerializableType
{
    /**
     * @var 'number' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var value-of<NumberCompareOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var float $value
     */
    #[JsonProperty('value')]
    public float $value;

    /**
     * @param array{
     *   type: 'number',
     *   operator: value-of<NumberCompareOperator>,
     *   value: float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->operator = $values['operator'];
        $this->value = $values['value'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
