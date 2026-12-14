<?php

namespace Brevo\User\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class GetCustomRolesResponseRolesItem extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var int $usersCount Number of users assigned to the role.
     */
    #[JsonProperty('users_count')]
    public int $usersCount;

    /**
     * @var ?array<string, string> $verticalAccess Access level per product area (for example `marketing`, `crm`, `conversation`).
     */
    #[JsonProperty('vertical_access'), ArrayType(['string' => 'string'])]
    public ?array $verticalAccess;

    /**
     * @param array{
     *   id: string,
     *   name: string,
     *   usersCount: int,
     *   verticalAccess?: ?array<string, string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->usersCount = $values['usersCount'];
        $this->verticalAccess = $values['verticalAccess'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
