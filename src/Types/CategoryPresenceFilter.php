<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class CategoryPresenceFilter extends JsonSerializableType
{
    /**
     * @var 'category' $type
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
     *   type: 'category',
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
