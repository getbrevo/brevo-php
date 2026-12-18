<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class CorporateSubAccountApiKeyPrivilegesItem extends JsonSerializableType
{
    /**
     * @var ?string $resource
     */
    #[JsonProperty('resource')]
    public ?string $resource;

    /**
     * @var ?value-of<CorporateSubAccountApiKeyPrivilegesItemAction> $action
     */
    #[JsonProperty('action')]
    public ?string $action;

    /**
     * @param array{
     *   resource?: ?string,
     *   action?: ?value-of<CorporateSubAccountApiKeyPrivilegesItemAction>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->resource = $values['resource'] ?? null;
        $this->action = $values['action'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
