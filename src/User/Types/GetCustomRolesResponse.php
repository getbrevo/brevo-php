<?php

namespace Brevo\User\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class GetCustomRolesResponse extends JsonSerializableType
{
    /**
     * @var int $count Total number of roles.
     */
    #[JsonProperty('count')]
    public int $count;

    /**
     * @var int $currentPage
     */
    #[JsonProperty('current_page')]
    public int $currentPage;

    /**
     * @var int $totalPages
     */
    #[JsonProperty('total_pages')]
    public int $totalPages;

    /**
     * @var array<GetCustomRolesResponseRolesItem> $roles
     */
    #[JsonProperty('roles'), ArrayType([GetCustomRolesResponseRolesItem::class])]
    public array $roles;

    /**
     * @param array{
     *   count: int,
     *   currentPage: int,
     *   totalPages: int,
     *   roles: array<GetCustomRolesResponseRolesItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->count = $values['count'];
        $this->currentPage = $values['currentPage'];
        $this->totalPages = $values['totalPages'];
        $this->roles = $values['roles'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
