<?php

namespace Brevo\Ecommerce\Requests;

use Brevo\Core\Json\JsonSerializableType;

class GetWishlistsRequest extends JsonSerializableType
{
    /**
     * @var ?string $emailId Email address of the contact. At least one of `email_id`, `phone_id` or `ext_id` is required.
     */
    public ?string $emailId;

    /**
     * @var ?string $phoneId Phone number of the contact, with country code
     */
    public ?string $phoneId;

    /**
     * @var ?string $extId Contact ID in your system
     */
    public ?string $extId;

    /**
     * @var ?string $storeId Return only the wishlists of this store
     */
    public ?string $storeId;

    /**
     * @param array{
     *   emailId?: ?string,
     *   phoneId?: ?string,
     *   extId?: ?string,
     *   storeId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->emailId = $values['emailId'] ?? null;
        $this->phoneId = $values['phoneId'] ?? null;
        $this->extId = $values['extId'] ?? null;
        $this->storeId = $values['storeId'] ?? null;
    }
}
