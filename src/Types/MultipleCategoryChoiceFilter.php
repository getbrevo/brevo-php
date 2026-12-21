<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * `values` are option ids.
 */
class MultipleCategoryChoiceFilter extends JsonSerializableType
{
    /**
     * @var 'multipleCategory' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var value-of<ChoiceOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var array<string> $values
     */
    #[JsonProperty('values'), ArrayType(['string'])]
    public array $values;

    /**
     * @param array{
     *   type: 'multipleCategory',
     *   operator: value-of<ChoiceOperator>,
     *   values: array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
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
