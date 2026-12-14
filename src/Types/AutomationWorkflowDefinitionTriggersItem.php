<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class AutomationWorkflowDefinitionTriggersItem extends JsonSerializableType
{
    /**
     * @var ?int $id Trigger id. Send it back as the trigger's `id` in `PUT /automation/workflows/{workflowId}` to keep the trigger.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $type Trigger type; `custom_event` for a custom event, whatever editor made it
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $source Where the event comes from, for example custom
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * @var ?AutomationWorkflowDefinitionTriggersItemReentry $reentry Whether a contact can enter the automation again. The same for every trigger of the workflow.
     */
    #[JsonProperty('reentry')]
    public ?AutomationWorkflowDefinitionTriggersItemReentry $reentry;

    /**
     * @var ?string $eventName custom_event only. The custom event's name.
     */
    #[JsonProperty('event_name')]
    public ?string $eventName;

    /**
     * @var ?array<array<string, mixed>> $lists Lists that start the automation, each `{"id", "name"}`
     */
    #[JsonProperty('lists'), ArrayType([['string' => 'mixed']])]
    public ?array $lists;

    /**
     * @var ?array<string, mixed> $segment The segment `{"id", "name"}`
     */
    #[JsonProperty('segment'), ArrayType(['string' => 'mixed'])]
    public ?array $segment;

    /**
     * @var ?array<string, mixed> $schedule When the trigger runs, as written to `POST /automation/workflows` (day_of_week is ISO, 1=Monday ... 7=Sunday)
     */
    #[JsonProperty('schedule'), ArrayType(['string' => 'mixed'])]
    public ?array $schedule;

    /**
     * @var ?string $attribute anniversary only. The date attribute.
     */
    #[JsonProperty('attribute')]
    public ?string $attribute;

    /**
     * @var ?string $when anniversary only. same_day, before_the_date or after_the_date.
     */
    #[JsonProperty('when')]
    public ?string $when;

    /**
     * @var ?array<string, mixed> $offset anniversary only. `{"duration", "unit"}`.
     */
    #[JsonProperty('offset'), ArrayType(['string' => 'mixed'])]
    public ?array $offset;

    /**
     * @var ?bool $incomplete True when the trigger was saved in the editor without its required choice (a custom event with no event, a list trigger with no list). It starts nothing, and the workflow cannot be edited through the API until it is completed in the editor.
     */
    #[JsonProperty('incomplete')]
    public ?bool $incomplete;

    /**
     * @param array{
     *   id?: ?int,
     *   type?: ?string,
     *   source?: ?string,
     *   reentry?: ?AutomationWorkflowDefinitionTriggersItemReentry,
     *   eventName?: ?string,
     *   lists?: ?array<array<string, mixed>>,
     *   segment?: ?array<string, mixed>,
     *   schedule?: ?array<string, mixed>,
     *   attribute?: ?string,
     *   when?: ?string,
     *   offset?: ?array<string, mixed>,
     *   incomplete?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->reentry = $values['reentry'] ?? null;
        $this->eventName = $values['eventName'] ?? null;
        $this->lists = $values['lists'] ?? null;
        $this->segment = $values['segment'] ?? null;
        $this->schedule = $values['schedule'] ?? null;
        $this->attribute = $values['attribute'] ?? null;
        $this->when = $values['when'] ?? null;
        $this->offset = $values['offset'] ?? null;
        $this->incomplete = $values['incomplete'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
