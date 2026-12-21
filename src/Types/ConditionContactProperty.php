<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\Union;

class ConditionContactProperty extends JsonSerializableType
{
    /**
     * @var 'email' $property
     */
    #[JsonProperty('property')]
    public string $property;

    /**
     * @var (
     *    TextValueFilter
     *   |TextPresenceFilter
     * ) $filter
     */
    #[JsonProperty('filter'), Union(TextValueFilter::class, TextPresenceFilter::class)]
    public TextValueFilter|TextPresenceFilter $filter;

    /**
     * @param array{
     *   property: 'email',
     *   filter: (
     *    TextValueFilter
     *   |TextPresenceFilter
     * ),
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->property = $values['property'];
        $this->filter = $values['filter'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
