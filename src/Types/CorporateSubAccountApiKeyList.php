<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class CorporateSubAccountApiKeyList extends JsonSerializableType
{
    /**
     * @var ?array<CorporateSubAccountApiKey> $keys API keys of the sub-account. Deleted keys are not returned.
     */
    #[JsonProperty('keys'), ArrayType([CorporateSubAccountApiKey::class])]
    public ?array $keys;

    /**
     * @var ?int $count Number of keys returned
     */
    #[JsonProperty('count')]
    public ?int $count;

    /**
     * @param array{
     *   keys?: ?array<CorporateSubAccountApiKey>,
     *   count?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->keys = $values['keys'] ?? null;
        $this->count = $values['count'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
