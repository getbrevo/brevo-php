<?php

namespace Brevo\Branding\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;
use DateTime;
use Brevo\Core\Types\Date;

/**
 * The brand kit
 */
class GetBrandResponseBranding extends JsonSerializableType
{
    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $domain
     */
    #[JsonProperty('domain')]
    public ?string $domain;

    /**
     * @var ?string $description
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $logo URL of the logo
     */
    #[JsonProperty('logo')]
    public ?string $logo;

    /**
     * @var ?array<string> $colors Brand colors, as `#RRGGBB`
     */
    #[JsonProperty('colors'), ArrayType(['string'])]
    public ?array $colors;

    /**
     * @var ?array<GetBrandResponseBrandingFontsItem> $fonts
     */
    #[JsonProperty('fonts'), ArrayType([GetBrandResponseBrandingFontsItem::class])]
    public ?array $fonts;

    /**
     * @var ?array<GetBrandResponseBrandingSocialMediaLinksItem> $socialMediaLinks
     */
    #[JsonProperty('socialMediaLinks'), ArrayType([GetBrandResponseBrandingSocialMediaLinksItem::class])]
    public ?array $socialMediaLinks;

    /**
     * @var ?array<GetBrandResponseBrandingSocialMediaIconsItem> $socialMediaIcons
     */
    #[JsonProperty('socialMediaIcons'), ArrayType([GetBrandResponseBrandingSocialMediaIconsItem::class])]
    public ?array $socialMediaIcons;

    /**
     * @var ?bool $fetched The kit was filled from a website lookup
     */
    #[JsonProperty('fetched')]
    public ?bool $fetched;

    /**
     * @var ?DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @param array{
     *   name?: ?string,
     *   domain?: ?string,
     *   description?: ?string,
     *   logo?: ?string,
     *   colors?: ?array<string>,
     *   fonts?: ?array<GetBrandResponseBrandingFontsItem>,
     *   socialMediaLinks?: ?array<GetBrandResponseBrandingSocialMediaLinksItem>,
     *   socialMediaIcons?: ?array<GetBrandResponseBrandingSocialMediaIconsItem>,
     *   fetched?: ?bool,
     *   updatedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->domain = $values['domain'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->logo = $values['logo'] ?? null;
        $this->colors = $values['colors'] ?? null;
        $this->fonts = $values['fonts'] ?? null;
        $this->socialMediaLinks = $values['socialMediaLinks'] ?? null;
        $this->socialMediaIcons = $values['socialMediaIcons'] ?? null;
        $this->fetched = $values['fetched'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
