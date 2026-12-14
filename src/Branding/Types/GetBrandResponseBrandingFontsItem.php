<?php

namespace Brevo\Branding\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class GetBrandResponseBrandingFontsItem extends JsonSerializableType
{
    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?value-of<GetBrandResponseBrandingFontsItemRole> $role
     */
    #[JsonProperty('role')]
    public ?string $role;

    /**
     * @var ?value-of<GetBrandResponseBrandingFontsItemType> $type
     */
    #[JsonProperty('type')]
    public ?string $type;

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
     *   name?: ?string,
     *   role?: ?value-of<GetBrandResponseBrandingFontsItemRole>,
     *   type?: ?value-of<GetBrandResponseBrandingFontsItemType>,
     *   fallback?: ?string,
     *   id?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->role = $values['role'] ?? null;
        $this->type = $values['type'] ?? null;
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
