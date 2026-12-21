<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class ConsentGroupMembershipAnyCondition extends JsonSerializableType
{
    /**
     * @var 'consentGroupMembership' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var value-of<MembershipOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var array<int> $consentGroupIds
     */
    #[JsonProperty('consentGroupIds'), ArrayType(['integer'])]
    public array $consentGroupIds;

    /**
     * @param array{
     *   type: 'consentGroupMembership',
     *   operator: value-of<MembershipOperator>,
     *   consentGroupIds: array<int>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->operator = $values['operator'];
        $this->consentGroupIds = $values['consentGroupIds'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
