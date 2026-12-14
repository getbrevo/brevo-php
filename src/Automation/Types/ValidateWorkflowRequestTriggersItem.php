<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\Union;
use Brevo\Core\Types\ArrayType;

class ValidateWorkflowRequestTriggersItem extends JsonSerializableType
{
    /**
     * @var (
     *    int
     *   |string
     * )|null $id Only with `workflow_id` (a dry run of an edit). The integer id of an existing trigger, as `GET /automation/workflows/{workflowId}` returns it, keeps that trigger. Without an id, or with a text label, the trigger is new. With `workflow_id`, a label written as a whole number, such as "3", is the id 3: it names the existing trigger 3, or is refused with `unknown_trigger_id`.
     */
    #[JsonProperty('id'), Union('integer', 'string', 'null')]
    public int|string|null $id;

    /**
     * @var value-of<ValidateWorkflowRequestTriggersItemType> $type Trigger type, as listed by `GET /automation/catalog`
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var ?array<ValidateWorkflowRequestTriggersItemListsItem> $lists added_to_lists and removed_from_lists only. Lists that start the automation when a contact is added to one of them (added_to_lists) or removed from one of them (removed_from_lists), each `{"id", "name"}` from `GET /contacts/lists`.
     */
    #[JsonProperty('lists'), ArrayType([ValidateWorkflowRequestTriggersItemListsItem::class])]
    public ?array $lists;

    /**
     * @var ?string $eventName custom_event only. Name of the custom event, at most 100 characters; one of `event_names` from `GET /automation/catalog`.
     */
    #[JsonProperty('event_name')]
    public ?string $eventName;

    /**
     * @var ?ValidateWorkflowRequestTriggersItemSegment $segment contact_match_one_segment only. The segment, `{"id", "name"}` from `GET /contacts/segments`.
     */
    #[JsonProperty('segment')]
    public ?ValidateWorkflowRequestTriggersItemSegment $segment;

    /**
     * @var ?array<string, mixed> $schedule contact_match_one_segment and anniversary. When the trigger runs. `time` (24-hour H:MM or HH:MM, for example 9:00, 09:00 or 14:30) and `timezone` (IANA, for example Europe/Paris) are required. contact_match_one_segment also takes `interval` (daily, weekly, monthly, yearly; daily when omitted) and only the fields that interval uses: daily `weekdays_only`; weekly `day_of_week` (required, ISO 1=Monday ... 7=Sunday); monthly `repeat_on` (required: first_day_of_month, last_day_of_month, specific_date_of_month or specific_day_of_week); yearly `month` (required, 1 to 12) and `repeat_on`. With repeat_on specific_date_of_month, `date_of_month` (1 to 31) is required; with specific_day_of_week, `week_of_month` (first, second, third, fourth, last) and `day_of_week` are; first_day_of_month and last_day_of_month take neither. A field the interval does not use is refused with invalid_value, an explicit 0 included, and in a yearly schedule date_of_month must exist in month (at most 29 in February, 30 in April, June, September and November). Errors point at the field, for example triggers[0].schedule.day_of_week. anniversary takes only time and timezone.
     */
    #[JsonProperty('schedule'), ArrayType(['string' => 'mixed'])]
    public ?array $schedule;

    /**
     * @var ?string $attribute anniversary only. Name of a date attribute, from `GET /contacts/attributes`; send the exact name: an exact match wins, a unique case-insensitive match is rewritten to the account's name, and names that differ only in case are refused with invalid_value listing them.
     */
    #[JsonProperty('attribute')]
    public ?string $attribute;

    /**
     * @var ?value-of<ValidateWorkflowRequestTriggersItemWhen> $when anniversary only. On the date, or before or after it by `offset`. Only the day and month are compared, so the trigger matches every year; a yearly send needs `reentry` allowed.
     */
    #[JsonProperty('when')]
    public ?string $when;

    /**
     * @var ?ValidateWorkflowRequestTriggersItemOffset $offset anniversary only. Required with before_the_date and after_the_date, not used with same_day.
     */
    #[JsonProperty('offset')]
    public ?ValidateWorkflowRequestTriggersItemOffset $offset;

    /**
     * @param array{
     *   type: value-of<ValidateWorkflowRequestTriggersItemType>,
     *   id?: (
     *    int
     *   |string
     * )|null,
     *   lists?: ?array<ValidateWorkflowRequestTriggersItemListsItem>,
     *   eventName?: ?string,
     *   segment?: ?ValidateWorkflowRequestTriggersItemSegment,
     *   schedule?: ?array<string, mixed>,
     *   attribute?: ?string,
     *   when?: ?value-of<ValidateWorkflowRequestTriggersItemWhen>,
     *   offset?: ?ValidateWorkflowRequestTriggersItemOffset,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'] ?? null;
        $this->type = $values['type'];
        $this->lists = $values['lists'] ?? null;
        $this->eventName = $values['eventName'] ?? null;
        $this->segment = $values['segment'] ?? null;
        $this->schedule = $values['schedule'] ?? null;
        $this->attribute = $values['attribute'] ?? null;
        $this->when = $values['when'] ?? null;
        $this->offset = $values['offset'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
