<?php

namespace Brevo\Automation\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Automation\Types\GetWorkflowMetricsRequestDateRange;

class GetWorkflowMetricsRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<GetWorkflowMetricsRequestDateRange> $dateRange A preset date range ending now. Cannot be combined with `from_date` or `to_date`.
     */
    public ?string $dateRange;

    /**
     * @var ?string $fromDate Start of a custom date range, `YYYY-MM-DD` or `YYYY-MM-DDThh:mm:ssZ`. Required with `to_date`, and before it.
     */
    public ?string $fromDate;

    /**
     * @var ?string $toDate End of a custom date range, `YYYY-MM-DD` or `YYYY-MM-DDThh:mm:ssZ`. Required with `from_date`.
     */
    public ?string $toDate;

    /**
     * @var ?'steps' $include `steps` adds the `steps` array to the response.
     */
    public ?string $include;

    /**
     * @param array{
     *   dateRange?: ?value-of<GetWorkflowMetricsRequestDateRange>,
     *   fromDate?: ?string,
     *   toDate?: ?string,
     *   include?: ?'steps',
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->dateRange = $values['dateRange'] ?? null;
        $this->fromDate = $values['fromDate'] ?? null;
        $this->toDate = $values['toDate'] ?? null;
        $this->include = $values['include'] ?? null;
    }
}
