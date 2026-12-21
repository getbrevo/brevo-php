<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class SegmentFolderList extends JsonSerializableType
{
    /**
     * @var int $count Total number of folders, not of segments.
     */
    #[JsonProperty('count')]
    public int $count;

    /**
     * @var array<SegmentFolder> $folders
     */
    #[JsonProperty('folders'), ArrayType([SegmentFolder::class])]
    public array $folders;

    /**
     * @param array{
     *   count: int,
     *   folders: array<SegmentFolder>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->count = $values['count'];
        $this->folders = $values['folders'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
