<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class PropertyFilter extends JsonSerializableType
{
    /**
     * @var string $property
     */
    #[JsonProperty('property')]
    public string $property;

    /**
     * @var EventPropertyFilter $filter
     */
    #[JsonProperty('filter')]
    public EventPropertyFilter $filter;

    /**
     * @param array{
     *   property: string,
     *   filter: EventPropertyFilter,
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
