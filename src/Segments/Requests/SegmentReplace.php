<?php

namespace Brevo\Segments\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Types\SegmentDefinition;

class SegmentReplace extends JsonSerializableType
{
    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $segmentFolderId
     */
    #[JsonProperty('segmentFolderId')]
    public ?string $segmentFolderId;

    /**
     * @var SegmentDefinition $definition
     */
    #[JsonProperty('definition')]
    public SegmentDefinition $definition;

    /**
     * @param array{
     *   name: string,
     *   definition: SegmentDefinition,
     *   segmentFolderId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->segmentFolderId = $values['segmentFolderId'] ?? null;
        $this->definition = $values['definition'];
    }
}
