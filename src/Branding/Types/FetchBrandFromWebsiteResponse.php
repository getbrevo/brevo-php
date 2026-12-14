<?php

namespace Brevo\Branding\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class FetchBrandFromWebsiteResponse extends JsonSerializableType
{
    /**
     * @var ?string $domain Domain that was looked up
     */
    #[JsonProperty('domain')]
    public ?string $domain;

    /**
     * @var ?array<string, mixed> $branding Suggested brand kit, in the same shape as `GET /branding/brand` returns. Not saved.
     */
    #[JsonProperty('branding'), ArrayType(['string' => 'mixed'])]
    public ?array $branding;

    /**
     * @param array{
     *   domain?: ?string,
     *   branding?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->domain = $values['domain'] ?? null;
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
