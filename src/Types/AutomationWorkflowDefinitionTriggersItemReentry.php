<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Whether a contact can enter the automation again. The same for every trigger of the workflow.
 */
class AutomationWorkflowDefinitionTriggersItemReentry extends JsonSerializableType
{
    /**
     * @var ?bool $allowed False: each contact runs the workflow at most once, ever
     */
    #[JsonProperty('allowed')]
    public ?bool $allowed;

    /**
     * @var ?string $delay Minimum time before a contact can enter again, ISO 8601; left out when none
     */
    #[JsonProperty('delay')]
    public ?string $delay;

    /**
     * @param array{
     *   allowed?: ?bool,
     *   delay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->allowed = $values['allowed'] ?? null;
        $this->delay = $values['delay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
