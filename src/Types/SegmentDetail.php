<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use DateTime;
use Brevo\Core\Types\Date;

/**
 * Returned by GET by id. The definition is translated from the stored segment on every request (never stored separately), in canonical form. All or nothing: if any condition can't be expressed in v1, `definition` is omitted.
 */
class SegmentDetail extends JsonSerializableType
{
    /**
     * @var int $id
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var string $segmentName
     */
    #[JsonProperty('segmentName')]
    public string $segmentName;

    /**
     * @var string $segmentFolderId
     */
    #[JsonProperty('segmentFolderId')]
    public string $segmentFolderId;

    /**
     * @var string $categoryName Folder name
     */
    #[JsonProperty('categoryName')]
    public string $categoryName;

    /**
     * @var DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @var DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $updatedAt;

    /**
     * @var ?int $contactCount
     */
    #[JsonProperty('contactCount')]
    public ?int $contactCount;

    /**
     * @var value-of<CountStatus> $countStatus
     */
    #[JsonProperty('countStatus')]
    public string $countStatus;

    /**
     * @var ?DateTime $countUpdatedAt
     */
    #[JsonProperty('countUpdatedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $countUpdatedAt;

    /**
     * @var ?SegmentDefinition $definition Omitted when the segment can't be expressed in v1.
     */
    #[JsonProperty('definition')]
    public ?SegmentDefinition $definition;

    /**
     * @param array{
     *   id: int,
     *   segmentName: string,
     *   segmentFolderId: string,
     *   categoryName: string,
     *   createdAt: DateTime,
     *   updatedAt: DateTime,
     *   countStatus: value-of<CountStatus>,
     *   contactCount?: ?int,
     *   countUpdatedAt?: ?DateTime,
     *   definition?: ?SegmentDefinition,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->segmentName = $values['segmentName'];
        $this->segmentFolderId = $values['segmentFolderId'];
        $this->categoryName = $values['categoryName'];
        $this->createdAt = $values['createdAt'];
        $this->updatedAt = $values['updatedAt'];
        $this->contactCount = $values['contactCount'] ?? null;
        $this->countStatus = $values['countStatus'];
        $this->countUpdatedAt = $values['countUpdatedAt'] ?? null;
        $this->definition = $values['definition'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
