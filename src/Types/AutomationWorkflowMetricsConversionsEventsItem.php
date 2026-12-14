<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class AutomationWorkflowMetricsConversionsEventsItem extends JsonSerializableType
{
    /**
     * @var ?int $id ID of the conversion event
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $name Name of the conversion event
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?int $count Number of conversions
     */
    #[JsonProperty('count')]
    public ?int $count;

    /**
     * @var ?float $revenue Revenue of the conversions
     */
    #[JsonProperty('revenue')]
    public ?float $revenue;

    /**
     * @param array{
     *   id?: ?int,
     *   name?: ?string,
     *   count?: ?int,
     *   revenue?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->count = $values['count'] ?? null;
        $this->revenue = $values['revenue'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
