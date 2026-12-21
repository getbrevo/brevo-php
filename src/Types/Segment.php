<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use DateTime;
use Brevo\Core\Types\Date;

class Segment extends JsonSerializableType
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
     * @param array{
     *   id: int,
     *   segmentName: string,
     *   segmentFolderId: string,
     *   categoryName: string,
     *   createdAt: DateTime,
     *   updatedAt: DateTime,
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
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
