<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Cannot be combined with `performed: false`. Defaults to atLeast 1.
 */
class Occurrence extends JsonSerializableType
{
    /**
     * @var value-of<OccurrenceOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var int $count
     */
    #[JsonProperty('count')]
    public int $count;

    /**
     * @param array{
     *   operator: value-of<OccurrenceOperator>,
     *   count: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->operator = $values['operator'];
        $this->count = $values['count'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
