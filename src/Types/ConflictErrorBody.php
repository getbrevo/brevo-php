<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class ConflictErrorBody extends JsonSerializableType
{
    /**
     * @var ?string $code Error code displayed in case of a failure
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var string $message Readable message associated to the failure
     */
    #[JsonProperty('message')]
    public string $message;

    /**
     * @var ?string $currentVersion version_conflict only. The automation's current version.
     */
    #[JsonProperty('current_version')]
    public ?string $currentVersion;

    /**
     * @var ?array<array<string, mixed>> $unsupported unsupported_workflow only. The parts the public API cannot express, each `{kind (trigger, step or workflow), id, type, reason}`.
     */
    #[JsonProperty('unsupported'), ArrayType([['string' => 'mixed']])]
    public ?array $unsupported;

    /**
     * @var ?array<string, mixed> $impact contacts_would_exit only. `{"waiting_contacts", "steps": [{id, type, waiting_contacts}]}`
     */
    #[JsonProperty('impact'), ArrayType(['string' => 'mixed'])]
    public ?array $impact;

    /**
     * @param array{
     *   message: string,
     *   code?: ?string,
     *   currentVersion?: ?string,
     *   unsupported?: ?array<array<string, mixed>>,
     *   impact?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->code = $values['code'] ?? null;
        $this->message = $values['message'];
        $this->currentVersion = $values['currentVersion'] ?? null;
        $this->unsupported = $values['unsupported'] ?? null;
        $this->impact = $values['impact'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
