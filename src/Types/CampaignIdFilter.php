<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class CampaignIdFilter extends JsonSerializableType
{
    /**
     * @var value-of<IdFilterOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var array<int> $values
     */
    #[JsonProperty('values'), ArrayType(['integer'])]
    public array $values;

    /**
     * @param array{
     *   operator: value-of<IdFilterOperator>,
     *   values: array<int>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->operator = $values['operator'];
        $this->values = $values['values'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
