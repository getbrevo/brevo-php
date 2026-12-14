<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use DateTime;
use Brevo\Core\Types\Date;

/**
 * The date range the metrics cover
 */
class AutomationWorkflowMetricsDateRange extends JsonSerializableType
{
    /**
     * @var ?string $period The `date_range` preset used, `custom` for `from_date` and `to_date`, or `all_time` when neither was given
     */
    #[JsonProperty('period')]
    public ?string $period;

    /**
     * @var ?DateTime $from Start of the range, UTC (`YYYY-MM-DDThh:mm:ssZ`). For `all_time`, 15 minutes before the workflow was created.
     */
    #[JsonProperty('from'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $from;

    /**
     * @var ?DateTime $to End of the range, UTC. For a preset or `all_time`, when the request was served; for a `to_date` given as a date, 23:59:59 that day.
     */
    #[JsonProperty('to'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $to;

    /**
     * @param array{
     *   period?: ?string,
     *   from?: ?DateTime,
     *   to?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->period = $values['period'] ?? null;
        $this->from = $values['from'] ?? null;
        $this->to = $values['to'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
