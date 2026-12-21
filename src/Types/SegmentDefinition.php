<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * The rules that decide which contacts are in the segment. `matchAny` lists groups combined with OR, and the `matchAll` of each group lists conditions combined with AND.
 */
class SegmentDefinition extends JsonSerializableType
{
    /**
     * @var array<MatchAllGroup> $matchAny A contact is in the segment if it matches at least one group.
     */
    #[JsonProperty('matchAny'), ArrayType([MatchAllGroup::class])]
    public array $matchAny;

    /**
     * @param array{
     *   matchAny: array<MatchAllGroup>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->matchAny = $values['matchAny'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
