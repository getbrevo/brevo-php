<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * Stored settings that `request` does not show and that an update keeps
 */
class AutomationWorkflowEditablePreserved extends JsonSerializableType
{
    /**
     * @var ?array<AutomationWorkflowEditablePreservedConditionsItem> $conditions Exit and reset conditions of the workflow
     */
    #[JsonProperty('conditions'), ArrayType([AutomationWorkflowEditablePreservedConditionsItem::class])]
    public ?array $conditions;

    /**
     * @var ?array<AutomationWorkflowEditablePreservedSettingsItem> $settings For each trigger or step of `request`, the stored settings it does not show
     */
    #[JsonProperty('settings'), ArrayType([AutomationWorkflowEditablePreservedSettingsItem::class])]
    public ?array $settings;

    /**
     * @param array{
     *   conditions?: ?array<AutomationWorkflowEditablePreservedConditionsItem>,
     *   settings?: ?array<AutomationWorkflowEditablePreservedSettingsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->conditions = $values['conditions'] ?? null;
        $this->settings = $values['settings'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
