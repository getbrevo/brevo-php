<?php

namespace Brevo\Ecommerce\Requests;

use Brevo\Core\Json\JsonSerializableType;

class DeleteWishlistRequest extends JsonSerializableType
{
    /**
     * @var ?string $storeId ID of the store the wishlist belongs to
     */
    public ?string $storeId;

    /**
     * @param array{
     *   storeId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->storeId = $values['storeId'] ?? null;
    }
}
