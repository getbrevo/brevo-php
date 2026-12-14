<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class AutomationWorkflowMetrics extends JsonSerializableType
{
    /**
     * @var ?int $id ID of the automation workflow
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $name Name of the automation workflow
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?value-of<AutomationWorkflowMetricsStatus> $status Current status of the workflow
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?AutomationWorkflowMetricsDateRange $dateRange The date range the metrics cover
     */
    #[JsonProperty('date_range')]
    public ?AutomationWorkflowMetricsDateRange $dateRange;

    /**
     * @var ?AutomationWorkflowMetricsThroughput $throughput Contacts over the date range, except `active_now`, which is a snapshot
     */
    #[JsonProperty('throughput')]
    public ?AutomationWorkflowMetricsThroughput $throughput;

    /**
     * @var ?AutomationWorkflowMetricsConversions $conversions Conversion events attributed to the workflow's message steps, each summed over the steps. `null` when the workflow has no conversion data, or conversion tracking is not enabled for the account.
     */
    #[JsonProperty('conversions')]
    public ?AutomationWorkflowMetricsConversions $conversions;

    /**
     * @var ?array<string, AutomationChannelMetrics> $channels Message metrics summed per channel, keyed by channel (`email`, `sms`, `whatsapp`, `push`). Only the channels the workflow sends through are present.
     */
    #[JsonProperty('channels'), ArrayType(['string' => AutomationChannelMetrics::class])]
    public ?array $channels;

    /**
     * @var ?array<AutomationWorkflowMetricsStepsItem> $steps Only with `include=steps`. Every step of the workflow, in order.
     */
    #[JsonProperty('steps'), ArrayType([AutomationWorkflowMetricsStepsItem::class])]
    public ?array $steps;

    /**
     * @param array{
     *   id?: ?int,
     *   name?: ?string,
     *   status?: ?value-of<AutomationWorkflowMetricsStatus>,
     *   dateRange?: ?AutomationWorkflowMetricsDateRange,
     *   throughput?: ?AutomationWorkflowMetricsThroughput,
     *   conversions?: ?AutomationWorkflowMetricsConversions,
     *   channels?: ?array<string, AutomationChannelMetrics>,
     *   steps?: ?array<AutomationWorkflowMetricsStepsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->dateRange = $values['dateRange'] ?? null;
        $this->throughput = $values['throughput'] ?? null;
        $this->conversions = $values['conversions'] ?? null;
        $this->channels = $values['channels'] ?? null;
        $this->steps = $values['steps'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
