<?php

namespace Brevo\CustomObjects\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * The source record this associated record belongs to. Only returned with `identifier_type`.
 */
class GetAssociatedRecordsResponseItemsItemSource extends JsonSerializableType
{
    /**
     * @var ?int $id Internal Brevo ID of the source record.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $identifier The value of `identifier` that names the source record, exactly as it was sent.
     */
    #[JsonProperty('identifier')]
    public ?string $identifier;

    /**
     * @param array{
     *   id?: ?int,
     *   identifier?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->identifier = $values['identifier'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
