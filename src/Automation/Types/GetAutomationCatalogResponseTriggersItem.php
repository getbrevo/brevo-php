<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class GetAutomationCatalogResponseTriggersItem extends JsonSerializableType
{
    /**
     * @var ?string $type The trigger type, as used in `triggers[].type`
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $category Category of the type, as accepted by the `category` parameter
     */
    #[JsonProperty('category')]
    public ?string $category;

    /**
     * @var ?string $description
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?array<string> $eventNames custom_event only. The custom events the account already receives; `event_name` must be one of them.
     */
    #[JsonProperty('event_names'), ArrayType(['string'])]
    public ?array $eventNames;

    /**
     * @var ?string $readiness no_event_yet for order_created or cart_updated when eCommerce is active but the account has not received such an event yet; the automation starts with the first one. Absent otherwise.
     */
    #[JsonProperty('readiness')]
    public ?string $readiness;

    /**
     * @param array{
     *   type?: ?string,
     *   category?: ?string,
     *   description?: ?string,
     *   eventNames?: ?array<string>,
     *   readiness?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->category = $values['category'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->eventNames = $values['eventNames'] ?? null;
        $this->readiness = $values['readiness'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
