<?php

namespace Brevo\MasterAccount\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use DateTime;
use Brevo\Core\Types\Date;
use Brevo\MasterAccount\Types\UpdateSubAccountApiKeyRequestAccessMode;
use Brevo\MasterAccount\Types\UpdateSubAccountApiKeyRequestPrivilegesItem;
use Brevo\Core\Types\ArrayType;
use Brevo\MasterAccount\Types\UpdateSubAccountApiKeyRequestStatus;

class UpdateSubAccountApiKeyRequest extends JsonSerializableType
{
    /**
     * @var ?string $name New name of the key, unique on the sub-account
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?DateTime $expiryAt New expiry timestamp, between 7 and 365 days from now
     */
    #[JsonProperty('expiry_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $expiryAt;

    /**
     * @var ?value-of<UpdateSubAccountApiKeyRequestAccessMode> $accessMode Access mode of the key. Required for `privileges` to be applied.
     */
    #[JsonProperty('access_mode')]
    public ?string $accessMode;

    /**
     * @var ?array<UpdateSubAccountApiKeyRequestPrivilegesItem> $privileges Privileges of the key, applied only when `access_mode` is sent
     */
    #[JsonProperty('privileges'), ArrayType([UpdateSubAccountApiKeyRequestPrivilegesItem::class])]
    public ?array $privileges;

    /**
     * @var ?value-of<UpdateSubAccountApiKeyRequestStatus> $status New status of the key. A `readonly` status is a suspension set by Brevo and cannot be set through this endpoint.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   name?: ?string,
     *   expiryAt?: ?DateTime,
     *   accessMode?: ?value-of<UpdateSubAccountApiKeyRequestAccessMode>,
     *   privileges?: ?array<UpdateSubAccountApiKeyRequestPrivilegesItem>,
     *   status?: ?value-of<UpdateSubAccountApiKeyRequestStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->expiryAt = $values['expiryAt'] ?? null;
        $this->accessMode = $values['accessMode'] ?? null;
        $this->privileges = $values['privileges'] ?? null;
        $this->status = $values['status'] ?? null;
    }
}
