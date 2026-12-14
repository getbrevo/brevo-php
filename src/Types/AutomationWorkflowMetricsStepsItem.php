<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class AutomationWorkflowMetricsStepsItem extends JsonSerializableType
{
    /**
     * @var ?int $id ID of the step
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $type Type of the step
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $channel Channel of a message step (`email`, `sms`, `whatsapp` or `push`), `null` otherwise
     */
    #[JsonProperty('channel')]
    public ?string $channel;

    /**
     * @var ?int $contacts Contacts that went through the step over the date range
     */
    #[JsonProperty('contacts')]
    public ?int $contacts;

    /**
     * @var ?AutomationChannelMetrics $metrics Message metrics of a message step, `null` otherwise
     */
    #[JsonProperty('metrics')]
    public ?AutomationChannelMetrics $metrics;

    /**
     * @param array{
     *   id?: ?int,
     *   type?: ?string,
     *   channel?: ?string,
     *   contacts?: ?int,
     *   metrics?: ?AutomationChannelMetrics,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->channel = $values['channel'] ?? null;
        $this->contacts = $values['contacts'] ?? null;
        $this->metrics = $values['metrics'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
