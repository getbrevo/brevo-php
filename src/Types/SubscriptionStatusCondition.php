<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Whether the contact is subscribed to marketing on email, SMS or WhatsApp.
 */
class SubscriptionStatusCondition extends JsonSerializableType
{
    /**
     * @var value-of<Channel> $channel
     */
    #[JsonProperty('channel')]
    public string $channel;

    /**
     * @var value-of<SubscriptionStatus> $status
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @param array{
     *   channel: value-of<Channel>,
     *   status: value-of<SubscriptionStatus>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->channel = $values['channel'];
        $this->status = $values['status'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
