<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class AutomationWorkflowEditablePreservedSettingsItem extends JsonSerializableType
{
    /**
     * @var ?string $path Path of the trigger or step in `request`, for example steps[2]
     */
    #[JsonProperty('path')]
    public ?string $path;

    /**
     * @var ?int $id
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?array<string> $fields
     */
    #[JsonProperty('fields'), ArrayType(['string'])]
    public ?array $fields;

    /**
     * @param array{
     *   path?: ?string,
     *   id?: ?int,
     *   fields?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->path = $values['path'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->fields = $values['fields'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
