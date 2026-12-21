<?php

namespace Brevo\Segments\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Types\SortOrder;

class ListSegmentsRequest extends JsonSerializableType
{
    /**
     * @var ?int $limit
     */
    public ?int $limit = 10;

    /**
     * @var ?int $offset
     */
    public ?int $offset = 0;

    /**
     * @var ?value-of<SortOrder> $sort
     */
    public ?string $sort;

    /**
     * @var ?string $segmentFolderId One folder id (24 hexadecimal characters). Returns only that folder's segments, and `count` is the filtered total. The default folder also returns segments without a folder or whose folder was deleted, as they are shown in it. An id that matches no folder returns 200 with an empty list; an empty or malformed value returns 400 invalid_parameter.
     */
    public ?string $segmentFolderId;

    /**
     * @param array{
     *   limit?: ?int,
     *   offset?: ?int,
     *   sort?: ?value-of<SortOrder>,
     *   segmentFolderId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
        $this->sort = $values['sort'] ?? null;
        $this->segmentFolderId = $values['segmentFolderId'] ?? null;
    }
}
