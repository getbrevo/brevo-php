<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class SegmentFolder extends JsonSerializableType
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
     * @var bool $isDefault `true` for the account's default folder, where a segment goes when create gets no `segmentFolderId`. Every account has exactly one.
     */
    #[JsonProperty('isDefault')]
    public bool $isDefault;

    /**
     * @var int $segmentCount Number of segments in the folder. The default folder also counts segments whose folder is missing or was deleted.
     */
    #[JsonProperty('segmentCount')]
    public int $segmentCount;

    /**
     * @param array{
     *   id: string,
     *   name: string,
     *   isDefault: bool,
     *   segmentCount: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->isDefault = $values['isDefault'];
        $this->segmentCount = $values['segmentCount'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
