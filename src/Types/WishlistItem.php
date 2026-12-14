<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use DateTime;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\Date;

class WishlistItem extends JsonSerializableType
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
     * @param array{
     *   productId: string,
     *   addedAt?: ?DateTime,
     *   quantity?: ?int,
     *   variantId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->addedAt = $values['addedAt'] ?? null;
        $this->productId = $values['productId'];
        $this->quantity = $values['quantity'] ?? null;
        $this->variantId = $values['variantId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
