<?php

namespace Brevo\Segments\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Types\SortOrder;

class ListSegmentFoldersRequest extends JsonSerializableType
{
    /**
     * @var ?int $limit Number of folders per page
     */
    public ?int $limit = 10;

    /**
     * @var ?int $offset Index of the first folder of the page
     */
    public ?int $offset = 0;

    /**
     * @var ?value-of<SortOrder> $sort
     */
    public ?string $sort;

    /**
     * @param array{
     *   limit?: ?int,
     *   offset?: ?int,
     *   sort?: ?value-of<SortOrder>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
        $this->sort = $values['sort'] ?? null;
    }
}
