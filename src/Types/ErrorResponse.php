<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class ErrorResponse extends JsonSerializableType
{
    /**
     * @var string $code A short, machine-readable code. The description of each error response lists the codes this endpoint can return. We may add new codes over time, so handle codes that are not listed.
     */
    #[JsonProperty('code')]
    public string $code;

    /**
     * @var string $message
     */
    #[JsonProperty('message')]
    public string $message;

    /**
     * @var ?array<ErrorDetail> $errors
     */
    #[JsonProperty('errors'), ArrayType([ErrorDetail::class])]
    public ?array $errors;

    /**
     * @param array{
     *   code: string,
     *   message: string,
     *   errors?: ?array<ErrorDetail>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->code = $values['code'];
        $this->message = $values['message'];
        $this->errors = $values['errors'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
