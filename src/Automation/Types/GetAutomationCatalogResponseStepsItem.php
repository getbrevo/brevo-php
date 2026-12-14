<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class GetAutomationCatalogResponseStepsItem extends JsonSerializableType
{
    /**
     * @var ?string $type The step type, as used in `steps[].type`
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
     * @var ?array<string> $unavailableFields Fields of this step that are not enabled for this account and are refused with `not_available`, for example ["auth", "headers"] on call_webhook when webhook authentication is not enabled. Absent when every field is available.
     */
    #[JsonProperty('unavailable_fields'), ArrayType(['string'])]
    public ?array $unavailableFields;

    /**
     * @param array{
     *   type?: ?string,
     *   category?: ?string,
     *   description?: ?string,
     *   unavailableFields?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->category = $values['category'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->unavailableFields = $values['unavailableFields'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
