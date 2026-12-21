<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class EventPropertyFilterBoolean extends JsonSerializableType
{
    /**
     * @var 'equals' $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var ?bool $value
     */
    #[JsonProperty('value')]
    public ?bool $value;

    /**
     * @param array{
     *   operator: 'equals',
     *   value?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->operator = $values['operator'];
        $this->value = $values['value'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
