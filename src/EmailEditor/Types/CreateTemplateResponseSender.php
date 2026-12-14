<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Sender stored on the template. Only returned when the template has a sender.
 */
class CreateTemplateResponseSender extends JsonSerializableType
{
    /**
     * @var ?int $id ID of the sender
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $name Name shown as the sender, as stored on the template
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $email Email address of the sender
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @param array{
     *   id?: ?int,
     *   name?: ?string,
     *   email?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->email = $values['email'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
