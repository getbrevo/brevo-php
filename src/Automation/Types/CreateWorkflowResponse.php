<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;
use Brevo\Types\AutomationWorkflowDefinition;

class CreateWorkflowResponse extends JsonSerializableType
{
    /**
     * @var ?int $id ID of the new automation. The draft is listed in Brevo under Automations.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $status Status of the new automation. Always a draft (inactive) until it is activated.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?array<CreateWorkflowResponseWarningsItem> $warnings Problems that do not block the draft but should be resolved before activating it, the same as validate returns, for example an email template that is inactive or has no sender, a recurring trigger without re-entry, or a list name replaced by the account's.
     */
    #[JsonProperty('warnings'), ArrayType([CreateWorkflowResponseWarningsItem::class])]
    public ?array $warnings;

    /**
     * @var ?AutomationWorkflowDefinition $definition The new workflow, as `GET /automation/workflows/{workflowId}` returns it, with `editor_url`
     */
    #[JsonProperty('definition')]
    public ?AutomationWorkflowDefinition $definition;

    /**
     * @param array{
     *   id?: ?int,
     *   status?: ?string,
     *   warnings?: ?array<CreateWorkflowResponseWarningsItem>,
     *   definition?: ?AutomationWorkflowDefinition,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->warnings = $values['warnings'] ?? null;
        $this->definition = $values['definition'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
