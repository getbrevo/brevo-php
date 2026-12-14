<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class UpdateWorkflowStatusResponse extends JsonSerializableType
{
    /**
     * @var ?bool $status True when the status changed
     */
    #[JsonProperty('status')]
    public ?bool $status;

    /**
     * @var ?string $reason Why the status was not changed, when it was not
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @param array{
     *   status?: ?bool,
     *   reason?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->reason = $values['reason'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
