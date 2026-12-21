<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class ConditionConsentGroupMembership extends JsonSerializableType
{
    /**
     * @var value-of<MembershipOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var ?array<int> $consentGroupIds
     */
    #[JsonProperty('consentGroupIds'), ArrayType(['integer'])]
    public ?array $consentGroupIds;

    /**
     * @param array{
     *   operator: value-of<MembershipOperator>,
     *   consentGroupIds?: ?array<int>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->operator = $values['operator'];
        $this->consentGroupIds = $values['consentGroupIds'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
