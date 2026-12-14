<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class ListWorkflowsResponse extends JsonSerializableType
{
    /**
     * @var ?int $totalWorkflowsCount Number of automations that match the filters, whatever `limit` and `offset`
     */
    #[JsonProperty('total_workflows_count')]
    public ?int $totalWorkflowsCount;

    /**
     * @var ?array<ListWorkflowsResponseWorkflowsItem> $workflows The matching automations, newest first
     */
    #[JsonProperty('workflows'), ArrayType([ListWorkflowsResponseWorkflowsItem::class])]
    public ?array $workflows;

    /**
     * @param array{
     *   totalWorkflowsCount?: ?int,
     *   workflows?: ?array<ListWorkflowsResponseWorkflowsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->totalWorkflowsCount = $values['totalWorkflowsCount'] ?? null;
        $this->workflows = $values['workflows'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
