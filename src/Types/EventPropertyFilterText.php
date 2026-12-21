<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class EventPropertyFilterText extends JsonSerializableType
{
    /**
     * @var value-of<TextValueOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var ?array<string> $values
     */
    #[JsonProperty('values'), ArrayType(['string'])]
    public ?array $values;

    /**
     * @param array{
     *   operator: value-of<TextValueOperator>,
     *   values?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->operator = $values['operator'];
        $this->values = $values['values'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
