<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class ConsentGroupMembershipNoneCondition extends JsonSerializableType
{
    /**
     * @var 'consentGroupMembership' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var 'inNone' $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @param array{
     *   type: 'consentGroupMembership',
     *   operator: 'inNone',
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
