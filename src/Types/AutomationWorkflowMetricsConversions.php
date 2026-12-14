<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * Conversion events attributed to the workflow's message steps, each summed over the steps. `null` when the workflow has no conversion data, or conversion tracking is not enabled for the account.
 */
class AutomationWorkflowMetricsConversions extends JsonSerializableType
{
    /**
     * @var ?string $currency Currency of `revenue`
     */
    #[JsonProperty('currency')]
    public ?string $currency;

    /**
     * @var ?array<AutomationWorkflowMetricsConversionsEventsItem> $events
     */
    #[JsonProperty('events'), ArrayType([AutomationWorkflowMetricsConversionsEventsItem::class])]
    public ?array $events;

    /**
     * @param array{
     *   currency?: ?string,
     *   events?: ?array<AutomationWorkflowMetricsConversionsEventsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->currency = $values['currency'] ?? null;
        $this->events = $values['events'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
