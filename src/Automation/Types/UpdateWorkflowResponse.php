<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;
use Brevo\Types\AutomationWorkflowDefinition;

class UpdateWorkflowResponse extends JsonSerializableType
{
    /**
     * @var ?int $id ID of the automation
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $status Status of the automation, unchanged by the edit
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $version The new version, the one `GET /automation/workflows/{workflowId}` now returns; send it with the next edit
     */
    #[JsonProperty('version')]
    public ?string $version;

    /**
     * @var ?array<UpdateWorkflowResponseWarningsItem> $warnings Problems that do not block, each with `path`, `code`, `message` and, for template warnings, `template_id`. The codes of validation with `workflow_id`, plus: `template_already_copied` (a step kept its copy of a template, so later edits of the source are not used); `contacts_may_exit` (steps of an active or paused workflow were removed, returned even when no contact was waiting on them); `restricted_by_plan`, `not_available`, `event_not_found`, `list_not_found`, `segment_not_found`, `attribute_not_found`, `workflow_not_found` and `workflow_step_not_found` on a trigger or step the edit kept unchanged (create would refuse them); and `propagation_incomplete` (the change is saved but may take up to an hour to reach running contacts; sending the same edit again repairs it).
     */
    #[JsonProperty('warnings'), ArrayType([UpdateWorkflowResponseWarningsItem::class])]
    public ?array $warnings;

    /**
     * @var ?array<string, mixed> $changes What the edit did: `workflow` `{"name_changed", "description_changed", "reentry_changed"}`; `triggers` and `steps` each `{"kept", "changed", "added" [{ref, id, type}], "replaced" [{old_id, old_type, id, type}], "removed", "moved"}` (`moved` is a subset of `kept`: kept nodes now at another place in the chain); and `templates` `{"copied" [{step_id, source_template_id, template_id}], "kept" [{step_id, template_id}]}`
     */
    #[JsonProperty('changes'), ArrayType(['string' => 'mixed'])]
    public ?array $changes;

    /**
     * @var ?array<string, mixed> $impact `{"waiting_contacts", "steps": [{id, type, waiting_contacts}]}`: the contacts that were waiting on removed steps of an active or paused automation
     */
    #[JsonProperty('impact'), ArrayType(['string' => 'mixed'])]
    public ?array $impact;

    /**
     * @var ?AutomationWorkflowDefinition $definition The workflow after the edit, as `GET /automation/workflows/{workflowId}` returns it
     */
    #[JsonProperty('definition')]
    public ?AutomationWorkflowDefinition $definition;

    /**
     * @param array{
     *   id?: ?int,
     *   status?: ?string,
     *   version?: ?string,
     *   warnings?: ?array<UpdateWorkflowResponseWarningsItem>,
     *   changes?: ?array<string, mixed>,
     *   impact?: ?array<string, mixed>,
     *   definition?: ?AutomationWorkflowDefinition,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->version = $values['version'] ?? null;
        $this->warnings = $values['warnings'] ?? null;
        $this->changes = $values['changes'] ?? null;
        $this->impact = $values['impact'] ?? null;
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
