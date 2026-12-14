<?php

namespace Brevo\Ecommerce\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Types\WishlistItem;
use Brevo\Core\Types\ArrayType;
use DateTime;
use Brevo\Core\Types\Date;

class GetWishlistsResponseWishlistsItem extends JsonSerializableType
{
    /**
     * @var ?string $id Wishlist ID as saved in the shop
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?array<WishlistItem> $items
     */
    #[JsonProperty('items'), ArrayType([WishlistItem::class])]
    public ?array $items;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $storeId
     */
    #[JsonProperty('storeId')]
    public ?string $storeId;

    /**
     * @var ?DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @param array{
     *   id?: ?string,
     *   items?: ?array<WishlistItem>,
     *   name?: ?string,
     *   storeId?: ?string,
     *   updatedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->items = $values['items'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->storeId = $values['storeId'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
