<?php

namespace Brevo\User\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class GetCustomRoleResponse extends JsonSerializableType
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
     * @var int $usersCount
     */
    #[JsonProperty('users_count')]
    public int $usersCount;

    /**
     * @var array<GetCustomRoleResponsePrivilegesItem> $privileges
     */
    #[JsonProperty('privileges'), ArrayType([GetCustomRoleResponsePrivilegesItem::class])]
    public array $privileges;

    /**
     * @param array{
     *   id: string,
     *   name: string,
     *   usersCount: int,
     *   privileges: array<GetCustomRoleResponsePrivilegesItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->usersCount = $values['usersCount'];
        $this->privileges = $values['privileges'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
