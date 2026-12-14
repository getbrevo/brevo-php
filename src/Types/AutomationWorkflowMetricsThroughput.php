<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Contacts over the date range, except `active_now`, which is a snapshot
 */
class AutomationWorkflowMetricsThroughput extends JsonSerializableType
{
    /**
     * @var ?int $started Contacts that started the workflow
     */
    #[JsonProperty('started')]
    public ?int $started;

    /**
     * @var ?int $finished Contacts that reached the end of the workflow
     */
    #[JsonProperty('finished')]
    public ?int $finished;

    /**
     * @var ?int $suspended Contacts that left the workflow before its end
     */
    #[JsonProperty('suspended')]
    public ?int $suspended;

    /**
     * @var ?AutomationWorkflowMetricsThroughputActiveNow $activeNow Contacts in the workflow when the request was served
     */
    #[JsonProperty('active_now')]
    public ?AutomationWorkflowMetricsThroughputActiveNow $activeNow;

    /**
     * @var ?AutomationWorkflowMetricsThroughputEntryBreakdown $entryBreakdown Contacts that started the workflow through the triggers it has now, and through triggers that were deleted since
     */
    #[JsonProperty('entry_breakdown')]
    public ?AutomationWorkflowMetricsThroughputEntryBreakdown $entryBreakdown;

    /**
     * @param array{
     *   started?: ?int,
     *   finished?: ?int,
     *   suspended?: ?int,
     *   activeNow?: ?AutomationWorkflowMetricsThroughputActiveNow,
     *   entryBreakdown?: ?AutomationWorkflowMetricsThroughputEntryBreakdown,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->started = $values['started'] ?? null;
        $this->finished = $values['finished'] ?? null;
        $this->suspended = $values['suspended'] ?? null;
        $this->activeNow = $values['activeNow'] ?? null;
        $this->entryBreakdown = $values['entryBreakdown'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
