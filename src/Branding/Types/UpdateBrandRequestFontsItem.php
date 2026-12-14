<?php

namespace Brevo\Branding\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class UpdateBrandRequestFontsItem extends JsonSerializableType
{
    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var value-of<UpdateBrandRequestFontsItemRole> $role
     */
    #[JsonProperty('role')]
    public string $role;

    /**
     * @var value-of<UpdateBrandRequestFontsItemType> $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var ?string $fallback
     */
    #[JsonProperty('fallback')]
    public ?string $fallback;

    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @param array{
     *   name: string,
     *   role: value-of<UpdateBrandRequestFontsItemRole>,
     *   type: value-of<UpdateBrandRequestFontsItemType>,
     *   fallback?: ?string,
     *   id?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->role = $values['role'];
        $this->type = $values['type'];
        $this->fallback = $values['fallback'] ?? null;
        $this->id = $values['id'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
