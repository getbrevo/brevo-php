<?php

namespace Brevo\MasterAccount\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use DateTime;
use Brevo\Core\Types\Date;
use Brevo\MasterAccount\Types\CreateSubAccountApiKeyRequestAccessMode;
use Brevo\MasterAccount\Types\CreateSubAccountApiKeyRequestPrivilegesItem;
use Brevo\Core\Types\ArrayType;

class CreateSubAccountApiKeyRequest extends JsonSerializableType
{
    /**
     * @var string $name Name of the API key, unique on the sub-account
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?DateTime $expiryAt Optional expiry timestamp. Omit it, or send null, for a key that never expires.
     */
    #[JsonProperty('expiry_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $expiryAt;

    /**
     * @var ?value-of<CreateSubAccountApiKeyRequestAccessMode> $accessMode Access mode of the key. Required for `privileges` to be applied.
     */
    #[JsonProperty('access_mode')]
    public ?string $accessMode;

    /**
     * @var ?array<CreateSubAccountApiKeyRequestPrivilegesItem> $privileges Privileges to grant when `access_mode` is `restricted`, where the list must not be empty. Ignored when `access_mode` is `full`.
     */
    #[JsonProperty('privileges'), ArrayType([CreateSubAccountApiKeyRequestPrivilegesItem::class])]
    public ?array $privileges;

    /**
     * @param array{
     *   name: string,
     *   expiryAt?: ?DateTime,
     *   accessMode?: ?value-of<CreateSubAccountApiKeyRequestAccessMode>,
     *   privileges?: ?array<CreateSubAccountApiKeyRequestPrivilegesItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->expiryAt = $values['expiryAt'] ?? null;
        $this->accessMode = $values['accessMode'] ?? null;
        $this->privileges = $values['privileges'] ?? null;
    }
}
