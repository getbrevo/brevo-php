<?php

namespace Brevo\Ecommerce\Requests;

use Brevo\Core\Json\JsonSerializableType;

class RemoveWishlistItemRequest extends JsonSerializableType
{
    /**
     * @var ?string $variantId ID of the variant to remove. Required when the product was added with a `variantId`.
     */
    public ?string $variantId;

    /**
     * @var ?string $storeId ID of the store the wishlist belongs to
     */
    public ?string $storeId;

    /**
     * @param array{
     *   variantId?: ?string,
     *   storeId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->variantId = $values['variantId'] ?? null;
        $this->storeId = $values['storeId'] ?? null;
    }
}
