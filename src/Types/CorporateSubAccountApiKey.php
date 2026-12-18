<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use DateTime;
use Brevo\Core\Types\Date;
use Brevo\Core\Types\ArrayType;

class CorporateSubAccountApiKey extends JsonSerializableType
{
    /**
     * @var ?string $key API key value. Masked (ending with the 6-character identifier) everywhere except in the response to the create call, which is the only time the full key is returned.
     */
    #[JsonProperty('key')]
    public ?string $key;

    /**
     * @var ?string $name Name of the API key
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $identifier 6-character alphanumeric key identifier, used as `keyId` in the key endpoints
     */
    #[JsonProperty('identifier')]
    public ?string $identifier;

    /**
     * @var ?string $status Status of the API key
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $email Email of the account that created the key
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?bool $isMcp Whether this is an MCP key
     */
    #[JsonProperty('is_mcp')]
    public ?bool $isMcp;

    /**
     * @var ?string $mcpKey MCP key value, only set for MCP keys
     */
    #[JsonProperty('mcp_key')]
    public ?string $mcpKey;

    /**
     * @var ?DateTime $createdDate Creation timestamp
     */
    #[JsonProperty('created_date'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdDate;

    /**
     * @var ?DateTime $updatedDate Last update timestamp
     */
    #[JsonProperty('updated_date'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedDate;

    /**
     * @var ?DateTime $lastUsedDate Last usage timestamp
     */
    #[JsonProperty('last_used_date'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastUsedDate;

    /**
     * @var ?DateTime $expiryAt Expiry timestamp, null if the key never expires
     */
    #[JsonProperty('expiry_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $expiryAt;

    /**
     * @var ?value-of<CorporateSubAccountApiKeyAccessMode> $accessMode Only set when the key has a privileges document configured
     */
    #[JsonProperty('access_mode')]
    public ?string $accessMode;

    /**
     * @var ?array<CorporateSubAccountApiKeyPrivilegesItem> $privileges Only set when `access_mode` is `restricted`
     */
    #[JsonProperty('privileges'), ArrayType([CorporateSubAccountApiKeyPrivilegesItem::class])]
    public ?array $privileges;

    /**
     * @param array{
     *   key?: ?string,
     *   name?: ?string,
     *   identifier?: ?string,
     *   status?: ?string,
     *   email?: ?string,
     *   isMcp?: ?bool,
     *   mcpKey?: ?string,
     *   createdDate?: ?DateTime,
     *   updatedDate?: ?DateTime,
     *   lastUsedDate?: ?DateTime,
     *   expiryAt?: ?DateTime,
     *   accessMode?: ?value-of<CorporateSubAccountApiKeyAccessMode>,
     *   privileges?: ?array<CorporateSubAccountApiKeyPrivilegesItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->key = $values['key'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->identifier = $values['identifier'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->isMcp = $values['isMcp'] ?? null;
        $this->mcpKey = $values['mcpKey'] ?? null;
        $this->createdDate = $values['createdDate'] ?? null;
        $this->updatedDate = $values['updatedDate'] ?? null;
        $this->lastUsedDate = $values['lastUsedDate'] ?? null;
        $this->expiryAt = $values['expiryAt'] ?? null;
        $this->accessMode = $values['accessMode'] ?? null;
        $this->privileges = $values['privileges'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
