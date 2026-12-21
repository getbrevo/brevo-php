<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class BooleanEqualsFilter extends JsonSerializableType
{
    /**
     * @var 'boolean' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var 'equals' $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var bool $value
     */
    #[JsonProperty('value')]
    public bool $value;

    /**
     * @param array{
     *   type: 'boolean',
     *   operator: 'equals',
     *   value: bool,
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
