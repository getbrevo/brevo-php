<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class ListMembershipAnyCondition extends JsonSerializableType
{
    /**
     * @var 'listMembership' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var value-of<MembershipOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var array<int> $listIds
     */
    #[JsonProperty('listIds'), ArrayType(['integer'])]
    public array $listIds;

    /**
     * @param array{
     *   type: 'listMembership',
     *   operator: value-of<MembershipOperator>,
     *   listIds: array<int>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->operator = $values['operator'];
        $this->listIds = $values['listIds'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
