<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class AutomationWorkflowEditablePreservedConditionsItem extends JsonSerializableType
{
    /**
     * @var ?value-of<AutomationWorkflowEditablePreservedConditionsItemKind> $kind
     */
    #[JsonProperty('kind')]
    public ?string $kind;

    /**
     * @var ?int $id
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $type The condition's stored event name
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   kind?: ?value-of<AutomationWorkflowEditablePreservedConditionsItemKind>,
     *   id?: ?int,
     *   type?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->kind = $values['kind'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
