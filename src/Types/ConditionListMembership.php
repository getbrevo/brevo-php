<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class ConditionListMembership extends JsonSerializableType
{
    /**
     * @var value-of<MembershipOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var ?array<int> $listIds
     */
    #[JsonProperty('listIds'), ArrayType(['integer'])]
    public ?array $listIds;

    /**
     * @param array{
     *   operator: value-of<MembershipOperator>,
     *   listIds?: ?array<int>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->operator = $values['operator'];
        $this->listIds = $values['listIds'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
