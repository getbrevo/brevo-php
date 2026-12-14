<?php

namespace Brevo\Wallet\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class WalletPassRedeemRequest extends JsonSerializableType
{
    /**
     * @var ?float $amountSpent Amount spent during the visit or transaction. Useful for point-of-sale integrations and purchase tracking.
     */
    #[JsonProperty('amountSpent')]
    public ?float $amountSpent;

    /**
     * @var ?array<string, mixed> $customData Arbitrary key/value pairs merged into the scan event's properties, for use in automations and segmentation (e.g. register id, cashier, department). Reserved keys take precedence over the same keys supplied here: `passId` is always set by the endpoint, and `location`, `amountSpent` and `eventTag` are replaced by the matching top-level fields when those are sent.
     */
    #[JsonProperty('customData'), ArrayType(['string' => 'mixed'])]
    public ?array $customData;

    /**
     * @var ?string $eventTag Free-form tag identifying the event or context of the scan (e.g. an event name a contact attended). Useful to segment or route automations.
     */
    #[JsonProperty('eventTag')]
    public ?string $eventTag;

    /**
     * @var ?string $location Location where the scan occurred. Can be a store name, address, or any identifier relevant to your use case.
     */
    #[JsonProperty('location')]
    public ?string $location;

    /**
     * @param array{
     *   amountSpent?: ?float,
     *   customData?: ?array<string, mixed>,
     *   eventTag?: ?string,
     *   location?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->amountSpent = $values['amountSpent'] ?? null;
        $this->customData = $values['customData'] ?? null;
        $this->eventTag = $values['eventTag'] ?? null;
        $this->location = $values['location'] ?? null;
    }
}
