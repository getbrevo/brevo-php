<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class GetAutomationCatalogResponseUnavailableTriggersItem extends JsonSerializableType
{
    /**
     * @var ?string $type The trigger type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $category Category of the type, as accepted by the `category` parameter
     */
    #[JsonProperty('category')]
    public ?string $category;

    /**
     * @var ?string $requires What is missing, for example ecommerce_activation
     */
    #[JsonProperty('requires')]
    public ?string $requires;

    /**
     * @var ?string $message What must be set up in Brevo before the trigger can be used.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @param array{
     *   type?: ?string,
     *   category?: ?string,
     *   requires?: ?string,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->category = $values['category'] ?? null;
        $this->requires = $values['requires'] ?? null;
        $this->message = $values['message'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
