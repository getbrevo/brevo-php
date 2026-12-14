<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * JSON Schema of one trigger object (for `triggers[]`) or one step object (for `steps[]`), with `title` (the type), `description`, `x-kind` (`trigger` or `step`), `properties`, `required` and `additionalProperties: false`. A field with `x-lookup` takes an ID from another resource; the value names that lookup (see the operation description).
 */
class GetAutomationStepSchemaResponse extends JsonSerializableType
{
    /**
     * @var ?string $title The type name
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $description What the trigger or step does
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?value-of<GetAutomationStepSchemaResponseXKind> $xKind trigger or step
     */
    #[JsonProperty('x-kind')]
    public ?string $xKind;

    /**
     * @var ?string $type Always object
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?array<string, mixed> $properties The fields of the trigger or step object, as JSON Schema
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'mixed'])]
    public ?array $properties;

    /**
     * @var ?array<string> $required Fields that must be sent
     */
    #[JsonProperty('required'), ArrayType(['string'])]
    public ?array $required;

    /**
     * @var ?bool $additionalProperties Always false. Unknown fields are refused.
     */
    #[JsonProperty('additionalProperties')]
    public ?bool $additionalProperties;

    /**
     * @param array{
     *   title?: ?string,
     *   description?: ?string,
     *   xKind?: ?value-of<GetAutomationStepSchemaResponseXKind>,
     *   type?: ?string,
     *   properties?: ?array<string, mixed>,
     *   required?: ?array<string>,
     *   additionalProperties?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->title = $values['title'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->xKind = $values['xKind'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->properties = $values['properties'] ?? null;
        $this->required = $values['required'] ?? null;
        $this->additionalProperties = $values['additionalProperties'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
