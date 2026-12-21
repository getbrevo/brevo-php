<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * Whether the contact triggered a tracked event (ecommerce or custom), how many times, when, and with which event properties.
 */
class EventCondition extends JsonSerializableType
{
    /**
     * @var string $eventName
     */
    #[JsonProperty('eventName')]
    public string $eventName;

    /**
     * @var ?string $source Event source, for example `ecommerce` or `custom`. Required only when the name exists in several sources.
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * @var ?bool $performed `false` = never did it in the timeframe.
     */
    #[JsonProperty('performed')]
    public ?bool $performed;

    /**
     * @var ?Occurrence $occurrence
     */
    #[JsonProperty('occurrence')]
    public ?Occurrence $occurrence;

    /**
     * @var ActivityTimeframe $timeframe
     */
    #[JsonProperty('timeframe')]
    public ActivityTimeframe $timeframe;

    /**
     * @var ?array<PropertyFilter> $propertyFilters All must match. Only for events with a typed property catalogue. An empty array is the same as omitting the field.
     */
    #[JsonProperty('propertyFilters'), ArrayType([PropertyFilter::class])]
    public ?array $propertyFilters;

    /**
     * @param array{
     *   eventName: string,
     *   timeframe: ActivityTimeframe,
     *   source?: ?string,
     *   performed?: ?bool,
     *   occurrence?: ?Occurrence,
     *   propertyFilters?: ?array<PropertyFilter>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->eventName = $values['eventName'];
        $this->source = $values['source'] ?? null;
        $this->performed = $values['performed'] ?? null;
        $this->occurrence = $values['occurrence'] ?? null;
        $this->timeframe = $values['timeframe'];
        $this->propertyFilters = $values['propertyFilters'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
