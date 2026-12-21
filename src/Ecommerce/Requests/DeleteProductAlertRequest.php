<?php

namespace Brevo\Ecommerce\Requests;

use Brevo\Core\Json\JsonSerializableType;

class DeleteProductAlertRequest extends JsonSerializableType
{
    /**
     * @var ?string $extId Contact ID in your system
     */
    public ?string $extId;

    /**
     * @var ?string $email Email address of the contact
     */
    public ?string $email;

    /**
     * @var ?string $sms Sms of the contact
     */
    public ?string $sms;

    /**
     * @param array{
     *   extId?: ?string,
     *   email?: ?string,
     *   sms?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->extId = $values['extId'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->sms = $values['sms'] ?? null;
    }
}
