<?php

namespace Brevo\Ecommerce\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class GetWishlistsResponse extends JsonSerializableType
{
    /**
     * @var ?int $count Number of wishlists of the contact
     */
    #[JsonProperty('count')]
    public ?int $count;

    /**
     * @var ?array<GetWishlistsResponseWishlistsItem> $wishlists
     */
    #[JsonProperty('wishlists'), ArrayType([GetWishlistsResponseWishlistsItem::class])]
    public ?array $wishlists;

    /**
     * @param array{
     *   count?: ?int,
     *   wishlists?: ?array<GetWishlistsResponseWishlistsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->count = $values['count'] ?? null;
        $this->wishlists = $values['wishlists'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
