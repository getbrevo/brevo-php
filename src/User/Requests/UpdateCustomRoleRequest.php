<?php

namespace Brevo\User\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\User\Types\UpdateCustomRoleRequestPrivilegesItem;
use Brevo\Core\Types\ArrayType;

class UpdateCustomRoleRequest extends JsonSerializableType
{
    /**
     * @var string $name Name of the role. Must be unique in the organization.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?bool $allFeaturesAccess Grant every feature available to the organization. When `true`, `privileges` is ignored.
     */
    #[JsonProperty('all_features_access')]
    public ?bool $allFeaturesAccess;

    /**
     * @var ?array<UpdateCustomRoleRequestPrivilegesItem> $privileges Feature permissions of the role. Required when `all_features_access` is `false`. Features and permissions are the same as for inviting a user.
     */
    #[JsonProperty('privileges'), ArrayType([UpdateCustomRoleRequestPrivilegesItem::class])]
    public ?array $privileges;

    /**
     * @param array{
     *   name: string,
     *   allFeaturesAccess?: ?bool,
     *   privileges?: ?array<UpdateCustomRoleRequestPrivilegesItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->allFeaturesAccess = $values['allFeaturesAccess'] ?? null;
        $this->privileges = $values['privileges'] ?? null;
    }
}
