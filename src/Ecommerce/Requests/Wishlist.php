<?php

namespace Brevo\Ecommerce\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Types\WishlistItem;
use Brevo\Core\Types\ArrayType;
use DateTime;
use Brevo\Core\Types\Date;

class Wishlist extends JsonSerializableType
{
    /**
     * @var ?bool $historical Set to `true` when importing past data, so that no `wishlist_item_added` or `wishlist_item_removed` event is generated.
     */
    #[JsonProperty('historical')]
    public ?bool $historical;

    /**
     * @var (
     *    mixed
     * ) $identifiers
     */
    #[JsonProperty('identifiers')]
    public mixed $identifiers;

    /**
     * @var ?array<WishlistItem> $items Complete list of the products in the wishlist (maximum 500). A product and variant pair can appear only once. Products that do not exist in your Brevo catalog are ignored.
     */
    #[JsonProperty('items'), ArrayType([WishlistItem::class])]
    public ?array $items;

    /**
     * @var string $name Name of the wishlist
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $storeId ID of the store the wishlist belongs to
     */
    #[JsonProperty('storeId')]
    public ?string $storeId;

    /**
     * @var ?DateTime $updatedAt UTC date-time (YYYY-MM-DDTHH:mm:ssZ) of the last change of the wishlist in the shop. Defaults to the time of the request. A request older than the stored wishlist is ignored.
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @param array{
     *   identifiers: (
     *    mixed
     * ),
     *   name: string,
     *   historical?: ?bool,
     *   items?: ?array<WishlistItem>,
     *   storeId?: ?string,
     *   updatedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->historical = $values['historical'] ?? null;
        $this->identifiers = $values['identifiers'];
        $this->items = $values['items'] ?? null;
        $this->name = $values['name'];
        $this->storeId = $values['storeId'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }
}
