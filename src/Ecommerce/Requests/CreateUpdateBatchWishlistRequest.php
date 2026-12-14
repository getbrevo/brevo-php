<?php

namespace Brevo\Ecommerce\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Ecommerce\Types\CreateUpdateBatchWishlistRequestWishlistsItem;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class CreateUpdateBatchWishlistRequest extends JsonSerializableType
{
    /**
     * @var array<CreateUpdateBatchWishlistRequestWishlistsItem> $wishlists Array of wishlists (1 to 100)
     */
    #[JsonProperty('wishlists'), ArrayType([CreateUpdateBatchWishlistRequestWishlistsItem::class])]
    public array $wishlists;

    /**
     * @param array{
     *   wishlists: array<CreateUpdateBatchWishlistRequestWishlistsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->wishlists = $values['wishlists'];
    }
}
