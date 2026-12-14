<?php

namespace Brevo\Branding\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class GetSocialIconsResponse extends JsonSerializableType
{
    /**
     * @var ?array<GetSocialIconsResponseSocialMediaIconsItem> $socialMediaIcons
     */
    #[JsonProperty('socialMediaIcons'), ArrayType([GetSocialIconsResponseSocialMediaIconsItem::class])]
    public ?array $socialMediaIcons;

    /**
     * @param array{
     *   socialMediaIcons?: ?array<GetSocialIconsResponseSocialMediaIconsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->socialMediaIcons = $values['socialMediaIcons'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
