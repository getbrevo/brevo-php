<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * A group of conditions. A contact matches the group only if it matches every condition in it.
 */
class MatchAllGroup extends JsonSerializableType
{
    /**
     * @var array<Condition> $matchAll A contact is in this group only if it matches every condition.
     */
    #[JsonProperty('matchAll'), ArrayType([Condition::class])]
    public array $matchAll;

    /**
     * @param array{
     *   matchAll: array<Condition>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->matchAll = $values['matchAll'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
