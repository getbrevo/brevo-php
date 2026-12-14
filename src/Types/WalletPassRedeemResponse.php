<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class WalletPassRedeemResponse extends JsonSerializableType
{
    /**
     * @var string $message Human-readable confirmation message.
     */
    #[JsonProperty('message')]
    public string $message;

    /**
     * @var bool $success Indicates whether the scan/redemption was recorded.
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   message: string,
     *   success: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->message = $values['message'];
        $this->success = $values['success'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
