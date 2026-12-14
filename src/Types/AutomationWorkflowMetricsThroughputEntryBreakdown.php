<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Contacts that started the workflow through the triggers it has now, and through triggers that were deleted since
 */
class AutomationWorkflowMetricsThroughputEntryBreakdown extends JsonSerializableType
{
    /**
     * @var ?int $throughDisplayedTriggers
     */
    #[JsonProperty('through_displayed_triggers')]
    public ?int $throughDisplayedTriggers;

    /**
     * @var ?int $throughDeletedTriggers
     */
    #[JsonProperty('through_deleted_triggers')]
    public ?int $throughDeletedTriggers;

    /**
     * @param array{
     *   throughDisplayedTriggers?: ?int,
     *   throughDeletedTriggers?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->throughDisplayedTriggers = $values['throughDisplayedTriggers'] ?? null;
        $this->throughDeletedTriggers = $values['throughDeletedTriggers'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
