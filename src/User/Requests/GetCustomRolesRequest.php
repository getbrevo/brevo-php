<?php

namespace Brevo\User\Requests;

use Brevo\Core\Json\JsonSerializableType;

class GetCustomRolesRequest extends JsonSerializableType
{
    /**
     * @var ?int $page Page number.
     */
    public ?int $page = 1;

    /**
     * @var ?int $limit Number of roles per page.
     */
    public ?int $limit = 10;

    /**
     * @var ?string $search Filter roles by name.
     */
    public ?string $search;

    /**
     * @param array{
     *   page?: ?int,
     *   limit?: ?int,
     *   search?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->page = $values['page'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->search = $values['search'] ?? null;
    }
}
