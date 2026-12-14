<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Contacts in the workflow when the request was served
 */
class AutomationWorkflowMetricsThroughputActiveNow extends JsonSerializableType
{
    /**
     * @var ?int $count
     */
    #[JsonProperty('count')]
    public ?int $count;

    /**
     * @var ?string $asOf When the count was taken
     */
    #[JsonProperty('as_of')]
    public ?string $asOf;

    /**
     * @param array{
     *   count?: ?int,
     *   asOf?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->count = $values['count'] ?? null;
        $this->asOf = $values['asOf'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
