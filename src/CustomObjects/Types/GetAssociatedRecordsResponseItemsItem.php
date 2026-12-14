<?php

namespace Brevo\CustomObjects\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class GetAssociatedRecordsResponseItemsItem extends JsonSerializableType
{
    /**
     * @var ?GetAssociatedRecordsResponseItemsItemSource $source The source record this associated record belongs to. Only returned with `identifier_type`.
     */
    #[JsonProperty('source')]
    public ?GetAssociatedRecordsResponseItemsItemSource $source;

    /**
     * @var ?GetAssociatedRecordsResponseItemsItemObject $object The associated record. `ext_id`, `attributes`, `created_at` and `updated_at` are omitted when they are not available for the record.
     */
    #[JsonProperty('object')]
    public ?GetAssociatedRecordsResponseItemsItemObject $object;

    /**
     * @var ?string $type Object type of the associated record.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   source?: ?GetAssociatedRecordsResponseItemsItemSource,
     *   object?: ?GetAssociatedRecordsResponseItemsItemObject,
     *   type?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->source = $values['source'] ?? null;
        $this->object = $values['object'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
