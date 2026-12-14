<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * The trigger types and step types this account can use, each with its name and a short description.
 */
class GetAutomationCatalogResponse extends JsonSerializableType
{
    /**
     * @var ?array<GetAutomationCatalogResponseTriggersItem> $triggers Trigger types this account can use
     */
    #[JsonProperty('triggers'), ArrayType([GetAutomationCatalogResponseTriggersItem::class])]
    public ?array $triggers;

    /**
     * @var ?array<GetAutomationCatalogResponseUnavailableTriggersItem> $unavailableTriggers Triggers this account cannot use yet, with what they need. Always present (empty when none).
     */
    #[JsonProperty('unavailable_triggers'), ArrayType([GetAutomationCatalogResponseUnavailableTriggersItem::class])]
    public ?array $unavailableTriggers;

    /**
     * @var ?array<GetAutomationCatalogResponseStepsItem> $steps Step types this account can use
     */
    #[JsonProperty('steps'), ArrayType([GetAutomationCatalogResponseStepsItem::class])]
    public ?array $steps;

    /**
     * @param array{
     *   triggers?: ?array<GetAutomationCatalogResponseTriggersItem>,
     *   unavailableTriggers?: ?array<GetAutomationCatalogResponseUnavailableTriggersItem>,
     *   steps?: ?array<GetAutomationCatalogResponseStepsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->triggers = $values['triggers'] ?? null;
        $this->unavailableTriggers = $values['unavailableTriggers'] ?? null;
        $this->steps = $values['steps'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
