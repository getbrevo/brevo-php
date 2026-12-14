<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\Union;
use Brevo\Core\Types\ArrayType;

class ValidateWorkflowRequestStepsItem extends JsonSerializableType
{
    /**
     * @var (
     *    int
     *   |string
     * ) $id Your label for this step, unique in the request. 1 to 32 letters, digits, _ or -. Not stored; Brevo assigns the real step IDs. With `workflow_id` (a dry run of an edit), the integer id of an existing step, as `GET /automation/workflows/{workflowId}` returns it, keeps that step; a text label adds a new step. With `workflow_id`, a label written as a whole number, such as "3", is not a label: it is the id 3, which names the existing step 3 of `workflow_id`, or is refused with `unknown_step_id` when the workflow has no step 3.
     */
    #[JsonProperty('id'), Union('integer', 'string')]
    public int|string $id;

    /**
     * @var value-of<ValidateWorkflowRequestStepsItemType> $type Step type, as listed by `GET /automation/catalog`
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var (
     *    int
     *   |string
     *   |null
     * ) $next The id or label of the step that runs after this one, or null for the last step. Always send it. With `workflow_id`, an integer refers to an existing step.
     */
    #[JsonProperty('next'), Union(new Union('integer', 'null'), new Union('string', 'null'))]
    public int|string|null $next;

    /**
     * @var ?array<string, mixed> $sendEmail send_email steps only: `{"template_id": <ID of an email template>}`, plus optional "tags" (a non-empty array of unique, non-empty strings), "frequency_cap" (true applies the account's email frequency cap), "send_window" (`{"timezone", "days": [{"day", "from", "to"}]}` or `{"timezone", "exact_date_time"}`) and "cc" and "bcc" (`{"contact_attribute": <exact name of a text attribute that holds an email address>}`; a unique case-insensitive match is rewritten to the account's name, names that differ only in case are refused with invalid_value). The template is copied for this automation.
     */
    #[JsonProperty('send_email'), ArrayType(['string' => 'mixed'])]
    public ?array $sendEmail;

    /**
     * @var ?array<string, mixed> $timeDelay time_delay steps only: `{"duration": "P2D"}`. ISO 8601 duration in months, weeks, days, hours and minutes; at least 1 minute, at most 999 minutes, hours or days and 60 months.
     */
    #[JsonProperty('time_delay'), ArrayType(['string' => 'mixed'])]
    public ?array $timeDelay;

    /**
     * @var ?array<string, mixed> $addToList add_to_list steps only: `{"lists": [{"id": <list ID>, "name": "<list name>"}]}`.
     */
    #[JsonProperty('add_to_list'), ArrayType(['string' => 'mixed'])]
    public ?array $addToList;

    /**
     * @var ?array<string, mixed> $removeFromList remove_from_list steps only: `{"lists": [{"id": <list ID>, "name": "<list name>"}]}`.
     */
    #[JsonProperty('remove_from_list'), ArrayType(['string' => 'mixed'])]
    public ?array $removeFromList;

    /**
     * @var ?array<string, mixed> $updateContactAttribute update_contact_attribute steps only: `{"attribute", "action": "set" or "clear", "type": "text", "boolean", "category", "date", "number" or "multiple_choice"}`. "attribute" is the exact name from `GET /contacts/attributes`: an exact match wins, a unique case-insensitive match is rewritten to the account's name, and names that differ only in case are refused with invalid_value listing them. An attribute that Brevo maintains itself, such as _LAST_EMAIL_OPEN_DATE, is refused with not_available; Brevo default attributes such as OPT_IN or DOUBLE_OPT-IN, and user attributes starting with "_", are accepted. With set: "value" (a string for text, true or false for boolean; for category both "index", the integer option value from the attribute's enumeration in `GET /contacts/attributes`, which is what is written to the contact, and "value", that option's label, shown in the editor (if they name different options, the contact gets the index's option); for date with "date_mode": "custom" a date YYYY-MM-DD such as 2026-12-25, any other format is refused); "date_mode": "dynamic" writes the date the step runs and takes no value. For number, set needs "operation": "replace", "add" or "subtract" and a JSON number "value" (not negative with add or subtract); "operation" is refused on other types. For multiple_choice, set takes a non-empty array of option labels from the attribute's multiCategoryOptions. clear takes no value.
     */
    #[JsonProperty('update_contact_attribute'), ArrayType(['string' => 'mixed'])]
    public ?array $updateContactAttribute;

    /**
     * @var ?array<string, mixed> $callWebhook call_webhook steps only: `{"url" (public http or https URL, at most 2048 characters, no credentials in it; localhost, private IP and cluster-internal hosts are refused), "include_contact_attributes": bool, "include_event_data": bool (sends the triggering event; when not every trigger is an event (order_created, cart_updated, custom_event, page_visited) it is accepted with an event_data_unavailable warning, and contacts that did not start from an event send no event data), "auth": {"type": "none", "basic" (username, password) or "token" (token)}, "headers": [{"key", "value"}] (at most 20; keys unique, compared ignoring case; no Authorization header with auth basic or token, which sets it)}`. Errors point at the field: auth.type, auth.username, auth.password, auth.token or headers[i].key. auth and headers are refused (not_available) when `GET /automation/catalog` lists them in call_webhook's `unavailable_fields`: webhook authentication is not enabled for this account. They are never returned by `GET /automation/workflows/{workflowId}`.
     */
    #[JsonProperty('call_webhook'), ArrayType(['string' => 'mixed'])]
    public ?array $callWebhook;

    /**
     * @var ?array<string, mixed> $sendSms send_sms steps only: `{"sender", "content", "sms_type": "transactional" or "marketing", "unicode": bool}`, or "template_id" (an SMS template from `GET /transactionalSMS/templates`, copied for the automation) instead of "content". Optional "send_window", as for send_email. Optional US compliance, text SMS only: "manage_us_compliance", "organisation_prefix", "unsubscribe_instructions" (the last two are used only with manage_us_compliance true). Warnings: unicode_needed when content has characters outside the GSM 7-bit alphabet and unicode is not true; us_compliance_off when organisation_prefix or unsubscribe_instructions are sent without manage_us_compliance true (they are not stored); event_data_unavailable when content uses event variables (`{{ params.* }}`) while not every trigger is an event and no event_data is set (they stay empty).
     */
    #[JsonProperty('send_sms'), ArrayType(['string' => 'mixed'])]
    public ?array $sendSms;

    /**
     * @var ?array<string, mixed> $deleteContact delete_contact steps only: `{}` (no fields). Deletes the contact and its data from the account, which cannot be undone. It must be the last step (next null).
     */
    #[JsonProperty('delete_contact'), ArrayType(['string' => 'mixed'])]
    public ?array $deleteContact;

    /**
     * @var ?array<string, mixed> $blocklistContact blocklist_contact steps only: `{"scope": "transactional", "marketing" or "both", "senders": [sender email addresses]}`. transactional blocks transactional emails from the senders listed, marketing every marketing email, both both of them. senders is required with transactional, optional with both and refused with marketing; take them from `GET /senders`, as they are not checked against the account.
     */
    #[JsonProperty('blocklist_contact'), ArrayType(['string' => 'mixed'])]
    public ?array $blocklistContact;

    /**
     * @var ?array<string, mixed> $startAnotherWorkflow start_another_workflow steps only: `{"workflow_id": <ID of another automation of the account>, "step_id": <optional step ID of that automation>}`. The contact moves into that automation, at its first step or at `step_id`. The target must be active when contacts reach the step, otherwise they skip it.
     */
    #[JsonProperty('start_another_workflow'), ArrayType(['string' => 'mixed'])]
    public ?array $startAnotherWorkflow;

    /**
     * @var ?array<string, mixed> $goToStep go_to_step steps only: `{"step": <id or label of another step of this automation>}`. Jumps back to that step; it ends its path, so its own `next` is null. A contact goes through the same go_to_step at most 5 times.
     */
    #[JsonProperty('go_to_step'), ArrayType(['string' => 'mixed'])]
    public ?array $goToStep;

    /**
     * @var ?array<string, mixed> $percentageSplit percentage_split steps only: `{"variants": [{"percentage": <above 0, at most one decimal>, "next": <first step of the path, or null>}]}`. Divides contacts at random between 2 or more paths whose percentages sum to 100; its own `next` is null. 2 variants on any plan, up to 10 on Enterprise and Pro plans.
     */
    #[JsonProperty('percentage_split'), ArrayType(['string' => 'mixed'])]
    public ?array $percentageSplit;

    /**
     * @param array{
     *   id: (
     *    int
     *   |string
     * ),
     *   type: value-of<ValidateWorkflowRequestStepsItemType>,
     *   next: (
     *    int
     *   |string
     *   |null
     * ),
     *   sendEmail?: ?array<string, mixed>,
     *   timeDelay?: ?array<string, mixed>,
     *   addToList?: ?array<string, mixed>,
     *   removeFromList?: ?array<string, mixed>,
     *   updateContactAttribute?: ?array<string, mixed>,
     *   callWebhook?: ?array<string, mixed>,
     *   sendSms?: ?array<string, mixed>,
     *   deleteContact?: ?array<string, mixed>,
     *   blocklistContact?: ?array<string, mixed>,
     *   startAnotherWorkflow?: ?array<string, mixed>,
     *   goToStep?: ?array<string, mixed>,
     *   percentageSplit?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->type = $values['type'];
        $this->next = $values['next'];
        $this->sendEmail = $values['sendEmail'] ?? null;
        $this->timeDelay = $values['timeDelay'] ?? null;
        $this->addToList = $values['addToList'] ?? null;
        $this->removeFromList = $values['removeFromList'] ?? null;
        $this->updateContactAttribute = $values['updateContactAttribute'] ?? null;
        $this->callWebhook = $values['callWebhook'] ?? null;
        $this->sendSms = $values['sendSms'] ?? null;
        $this->deleteContact = $values['deleteContact'] ?? null;
        $this->blocklistContact = $values['blocklistContact'] ?? null;
        $this->startAnotherWorkflow = $values['startAnotherWorkflow'] ?? null;
        $this->goToStep = $values['goToStep'] ?? null;
        $this->percentageSplit = $values['percentageSplit'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
