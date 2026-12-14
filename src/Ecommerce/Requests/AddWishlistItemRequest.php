<?php

namespace Brevo\Ecommerce\Requests;

use Brevo\Core\Json\JsonSerializableType;
use DateTime;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\Date;

class AddWishlistItemRequest extends JsonSerializableType
{
    /**
     * @var ?DateTime $addedAt UTC date-time (YYYY-MM-DDTHH:mm:ssZ) when the product was added to the wishlist. Defaults to the time of the request.
     */
    #[JsonProperty('addedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $addedAt;

    /**
     * @var string $productId Product ID as saved in the shop
     */
    #[JsonProperty('productId')]
    public string $productId;

    /**
     * @var ?int $quantity Wished quantity
     */
    #[JsonProperty('quantity')]
    public ?int $quantity;

    /**
     * @var ?string $variantId ID of the wished variant, as saved in the shop. When set, the variant must exist as a product in your Brevo catalog.
     */
    #[JsonProperty('variantId')]
    public ?string $variantId;

    /**
     * @var (
     *    mixed
     * ) $identifiers
     */
    #[JsonProperty('identifiers')]
    public mixed $identifiers;

    /**
     * @var ?string $name Name of the wishlist. Used when the wishlist is created by this request, or to rename it.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $storeId ID of the store the wishlist belongs to
     */
    #[JsonProperty('storeId')]
    public ?string $storeId;

    /**
     * @param array{
     *   productId: string,
     *   identifiers: (
     *    mixed
     * ),
     *   addedAt?: ?DateTime,
     *   quantity?: ?int,
     *   variantId?: ?string,
     *   name?: ?string,
     *   storeId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->addedAt = $values['addedAt'] ?? null;
        $this->productId = $values['productId'];
        $this->quantity = $values['quantity'] ?? null;
        $this->variantId = $values['variantId'] ?? null;
        $this->identifiers = $values['identifiers'];
        $this->name = $values['name'] ?? null;
        $this->storeId = $values['storeId'] ?? null;
    }
}
