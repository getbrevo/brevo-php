<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * contact_match_one_segment only. The segment, `{"id", "name"}` from `GET /contacts/segments`.
 */
class ValidateWorkflowRequestTriggersItemSegment extends JsonSerializableType
{
    /**
     * @var int $id Segment ID
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var string $name Segment name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @param array{
     *   id: int,
     *   name: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
