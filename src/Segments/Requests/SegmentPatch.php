<?php

namespace Brevo\Segments\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class SegmentPatch extends JsonSerializableType
{
    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $segmentFolderId
     */
    #[JsonProperty('segmentFolderId')]
    public ?string $segmentFolderId;

    /**
     * @param array{
     *   name?: ?string,
     *   segmentFolderId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->segmentFolderId = $values['segmentFolderId'] ?? null;
    }
}
