<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\Union;

class ContactDateCondition extends JsonSerializableType
{
    /**
     * @var 'contactProperty' $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var value-of<ContactDateProperty> $property
     */
    #[JsonProperty('property')]
    public string $property;

    /**
     * @var (
     *    DateInTimeframeFilter
     *   |DatePresenceFilter
     * ) $filter
     */
    #[JsonProperty('filter'), Union(DateInTimeframeFilter::class, DatePresenceFilter::class)]
    public DateInTimeframeFilter|DatePresenceFilter $filter;

    /**
     * @param array{
     *   type: 'contactProperty',
     *   property: value-of<ContactDateProperty>,
     *   filter: (
     *    DateInTimeframeFilter
     *   |DatePresenceFilter
     * ),
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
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
