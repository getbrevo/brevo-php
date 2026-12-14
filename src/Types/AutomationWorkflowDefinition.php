<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * An automation workflow as `GET /automation/workflows/{workflowId}` returns it
 */
class AutomationWorkflowDefinition extends JsonSerializableType
{
    /**
     * @var int $id ID of the automation
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var string $name Name of the automation
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $description Internal description of the automation, when it has one
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var string $version Identifies the current content of the automation; `PUT /automation/workflows/{workflowId}` needs it
     */
    #[JsonProperty('version')]
    public string $version;

    /**
     * @var value-of<AutomationWorkflowDefinitionStatus> $status active, pause, or inactive (a draft or a stopped automation)
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var ?string $editor Editor the automation was built with
     */
    #[JsonProperty('editor')]
    public ?string $editor;

    /**
     * @var ?string $editorUrl Link that opens the automation in the Brevo automation editor; left out when not available
     */
    #[JsonProperty('editor_url')]
    public ?string $editorUrl;

    /**
     * @var array<AutomationWorkflowDefinitionTriggersItem> $triggers Entry triggers, each with `id`, `type`, `source` and `reentry` `{"allowed", "delay"}`, plus the trigger's settings with the same names as in `POST /automation/workflows`, when they are stored: `lists` [`{"id", "name"}`], `segment` `{"id", "name"}`, `schedule` `{"time", "timezone", "interval", "day_of_week", ...}`, `attribute`, `when` and `offset` `{"duration", "unit"}` for anniversary, `event_name` for a custom event. A custom event trigger has type `custom_event`, whatever editor made it. A setting that is not stored is left out.
     */
    #[JsonProperty('triggers'), ArrayType([AutomationWorkflowDefinitionTriggersItem::class])]
    public array $triggers;

    /**
     * @var array<AutomationWorkflowDefinitionStepsItem> $steps Steps in path order, each with `id`, `type` and `next` (the following step id, or null). A delay reads back as `wait` `{"mode", "duration"}`; an email, SMS, WhatsApp or push message as `message` `{"channel", "template_id"}`, and an email `message` also has `template_name` and `subject`, the name and subject of the template the step sends (its copy; left out when the template is missing), and `source_template_id` when known. Conditions and splits carry their branches, and their own `next` is null. A `percentage_split` reads back both as `split.variants` and as a `percentage_split` object, in the shape create and update take. The settings of a step are in the object named after its type, with the same names as in `POST /automation/workflows`, when they are stored: `add_to_list` and `remove_from_list` `{"lists"}`, `update_contact_attribute` `{"attribute", "action", "type", "value", "index", "date_mode", "operation"}`, `call_webhook` `{"url", "include_contact_attributes", "include_event_data"}`, `send_sms` `{"sender", "content" or "template_id", "sms_type", "send_window", "event_data", ...}`, `send_email` `{"tags", "frequency_cap", "send_window", "cc", "bcc", "event_data"}` next to its `message`, `blocklist_contact` `{"scope", "senders"}`, `delete_contact` `{}`, `start_another_workflow` `{"workflow_id", "step_id", "workflow_name", "step_name"}` and `go_to_step` `{"step"}`. Webhook auth and headers are never returned, and a webhook `url` reads back as its origin only (`https://host`): its path and query can hold a secret. A setting that is not stored is left out.
     */
    #[JsonProperty('steps'), ArrayType([AutomationWorkflowDefinitionStepsItem::class])]
    public array $steps;

    /**
     * @param array{
     *   id: int,
     *   name: string,
     *   version: string,
     *   status: value-of<AutomationWorkflowDefinitionStatus>,
     *   triggers: array<AutomationWorkflowDefinitionTriggersItem>,
     *   steps: array<AutomationWorkflowDefinitionStepsItem>,
     *   description?: ?string,
     *   editor?: ?string,
     *   editorUrl?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->description = $values['description'] ?? null;
        $this->version = $values['version'];
        $this->status = $values['status'];
        $this->editor = $values['editor'] ?? null;
        $this->editorUrl = $values['editorUrl'] ?? null;
        $this->triggers = $values['triggers'];
        $this->steps = $values['steps'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
