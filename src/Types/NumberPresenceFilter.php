<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class NumberPresenceFilter extends JsonSerializableType
{
    /**
     * @var 'number' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var value-of<PresenceOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @param array{
     *   type: 'number',
     *   operator: value-of<PresenceOperator>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->operator = $values['operator'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
