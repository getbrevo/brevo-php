<?php

namespace Brevo\CustomObjects\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class GetAssociatedRecordsResponse extends JsonSerializableType
{
    /**
     * @var ?bool $hasMore `true` when at least one more associated record exists after this page.
     */
    #[JsonProperty('has_more')]
    public ?bool $hasMore;

    /**
     * @var ?array<GetAssociatedRecordsResponseItemsItem> $items Associated records for this page, up to 20 per page (up to `limit` with `identifier_type`). Fewer when the last page is reached, empty when the source records have no matching associations.
     */
    #[JsonProperty('items'), ArrayType([GetAssociatedRecordsResponseItemsItem::class])]
    public ?array $items;

    /**
     * @var ?int $offset The offset that was requested.
     */
    #[JsonProperty('offset')]
    public ?int $offset;

    /**
     * @var ?array<GetAssociatedRecordsResponseErrorsItem> $errors Only returned with `identifier_type`, and then always present: the identifiers that return no records, in request order. Empty when every identifier matches a source record.
     */
    #[JsonProperty('errors'), ArrayType([GetAssociatedRecordsResponseErrorsItem::class])]
    public ?array $errors;

    /**
     * @param array{
     *   hasMore?: ?bool,
     *   items?: ?array<GetAssociatedRecordsResponseItemsItem>,
     *   offset?: ?int,
     *   errors?: ?array<GetAssociatedRecordsResponseErrorsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->hasMore = $values['hasMore'] ?? null;
        $this->items = $values['items'] ?? null;
        $this->offset = $values['offset'] ?? null;
        $this->errors = $values['errors'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
