<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;
use Brevo\Types\AutomationWorkflowDefinition;

class ValidateWorkflowResponse extends JsonSerializableType
{
    /**
     * @var ?bool $valid True when `POST /automation/workflows` would accept this body
     */
    #[JsonProperty('valid')]
    public ?bool $valid;

    /**
     * @var ?array<ValidateWorkflowResponseErrorsItem> $errors Every problem found, each with the JSON `path` in the request (for example steps[2].time_delay.duration), a `code` (required, invalid_value, invalid_graph, unknown_field (a key the request does not have; `version` or `confirm_contact_exit` without `workflow_id` means an update body: validate it with `workflow_id`), unknown_step, unsupported_type, restricted_by_plan, not_available, event_not_found, template_not_found; with `workflow_id` also version_required, version_conflict, unsupported_workflow, unknown_step_id, unknown_trigger_id, unsupported_setting and contacts_would_exit) and a `message`. Empty when valid.
     */
    #[JsonProperty('errors'), ArrayType([ValidateWorkflowResponseErrorsItem::class])]
    public ?array $errors;

    /**
     * @var ?array<ValidateWorkflowResponseWarningsItem> $warnings Problems that do not block the draft but should be resolved before activating it, each with `path`, `code` and `message`: template_inactive and template_no_sender (with `template_id`; a template made with `POST /smtp/templates` sends from the sender of its `senderId`, so pass an active sender from `GET /senders` when you make one), reentry_recommended (path triggers[i]) for an order_created, cart_updated, page_visited, contact_match_one_segment or anniversary trigger when `reentry` is not allowed, because each contact will then run the workflow at most once, ever; list_name_replaced and segment_name_replaced (a list or segment name differs from the account's; the account's name is stored); unicode_needed (SMS content with characters outside the GSM 7-bit alphabet and unicode false); us_compliance_off (organisation_prefix or unsubscribe_instructions sent with manage_us_compliance false; they are not stored); event_data_unavailable (a call_webhook include_event_data, or SMS content with `{{ params.* }}` and no event_data, when not every trigger is an event: the event variables stay empty).
     */
    #[JsonProperty('warnings'), ArrayType([ValidateWorkflowResponseWarningsItem::class])]
    public ?array $warnings;

    /**
     * @var ?AutomationWorkflowDefinition $definition When valid, the automation as it would be created or, with `workflow_id`, as it would be after the edit. Its `version` is only a preview of the version after the edit; never send it as `version` (send `current_version`).
     */
    #[JsonProperty('definition')]
    public ?AutomationWorkflowDefinition $definition;

    /**
     * @var ?array<string, mixed> $changes With `workflow_id` only. What the edit would do, as `PUT /automation/workflows/{workflowId}` returns it (workflow name_changed, description_changed and reentry_changed; triggers and steps kept, changed, added, replaced, removed, moved, where moved is a subset of kept; templates copied and kept)
     */
    #[JsonProperty('changes'), ArrayType(['string' => 'mixed'])]
    public ?array $changes;

    /**
     * @var ?array<string, mixed> $impact With `workflow_id` only. `{"waiting_contacts", "steps": [{id, type, waiting_contacts}]}`: the contacts waiting on steps the edit removes from an active or paused automation; they would leave it
     */
    #[JsonProperty('impact'), ArrayType(['string' => 'mixed'])]
    public ?array $impact;

    /**
     * @var ?string $currentVersion With `workflow_id`, always (valid or not). The automation's stored version, the one to send as `version` to `PUT /automation/workflows/{workflowId}`; when it differs from the `version` you sent, the answer has a version_conflict error.
     */
    #[JsonProperty('current_version')]
    public ?string $currentVersion;

    /**
     * @var ?array<array<string, mixed>> $unsupported With `workflow_id`, on an unsupported_workflow error only. The parts the public API cannot express, each `{kind (trigger, step, condition or workflow, as for more than 3 entry triggers), id, type, reason}`; the automation can only be edited in the Brevo editor.
     */
    #[JsonProperty('unsupported'), ArrayType([['string' => 'mixed']])]
    public ?array $unsupported;

    /**
     * @param array{
     *   valid?: ?bool,
     *   errors?: ?array<ValidateWorkflowResponseErrorsItem>,
     *   warnings?: ?array<ValidateWorkflowResponseWarningsItem>,
     *   definition?: ?AutomationWorkflowDefinition,
     *   changes?: ?array<string, mixed>,
     *   impact?: ?array<string, mixed>,
     *   currentVersion?: ?string,
     *   unsupported?: ?array<array<string, mixed>>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->valid = $values['valid'] ?? null;
        $this->errors = $values['errors'] ?? null;
        $this->warnings = $values['warnings'] ?? null;
        $this->definition = $values['definition'] ?? null;
        $this->changes = $values['changes'] ?? null;
        $this->impact = $values['impact'] ?? null;
        $this->currentVersion = $values['currentVersion'] ?? null;
        $this->unsupported = $values['unsupported'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
