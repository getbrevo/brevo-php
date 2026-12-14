<?php

namespace Brevo\Branding\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class GetBrandResponse extends JsonSerializableType
{
    /**
     * @var ?string $website Website of the brand kit
     */
    #[JsonProperty('website')]
    public ?string $website;

    /**
     * @var ?GetBrandResponseBranding $branding The brand kit
     */
    #[JsonProperty('branding')]
    public ?GetBrandResponseBranding $branding;

    /**
     * @param array{
     *   website?: ?string,
     *   branding?: ?GetBrandResponseBranding,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->website = $values['website'] ?? null;
        $this->branding = $values['branding'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
