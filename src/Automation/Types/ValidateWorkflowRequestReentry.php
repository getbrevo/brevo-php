<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Optional. Whether a contact can enter the automation again: `{"allowed": true, "delay": "P1D"}`. Omitted = each contact runs this workflow at most once, ever. Set allowed:true (optionally delay) for recurring intents like every order/visit/week/year. `delay` is one ISO 8601 unit (P1M, P2W, P3D, PT5H, PT30M, at most 12 months), the minimum time before the same contact can enter again. Send `delay` only with `allowed: true`; it is refused otherwise. Without `allowed: true`, validate and create return a `reentry_recommended` warning for each order_created, cart_updated, page_visited, contact_match_one_segment or anniversary trigger.
 */
class ValidateWorkflowRequestReentry extends JsonSerializableType
{
    /**
     * @var ?bool $allowed Contacts can enter the automation again. Omitted or false = each contact runs this workflow at most once, ever.
     */
    #[JsonProperty('allowed')]
    public ?bool $allowed;

    /**
     * @var ?string $delay Minimum time before a contact can enter again, one ISO 8601 unit such as P1D
     */
    #[JsonProperty('delay')]
    public ?string $delay;

    /**
     * @param array{
     *   allowed?: ?bool,
     *   delay?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->allowed = $values['allowed'] ?? null;
        $this->delay = $values['delay'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
