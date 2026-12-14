<?php

namespace Brevo\CustomObjects\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class GetAssociatedRecordsResponseErrorsItem extends JsonSerializableType
{
    /**
     * @var ?string $identifier The value of `identifier` as it was sent.
     */
    #[JsonProperty('identifier')]
    public ?string $identifier;

    /**
     * @var ?value-of<GetAssociatedRecordsResponseErrorsItemCode> $code `not_found`: no record of `object_type` matches the identifier. `invalid_identifier`: the value is not valid for `identifier_type`, for example empty, or not a positive integer for `object_id` or `contact_id`. `duplicate_identifier`: the identifier names the same source record as an earlier identifier, so its associated records are returned only once, under the earlier identifier.
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var ?string $message Human-readable explanation of the error.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @param array{
     *   identifier?: ?string,
     *   code?: ?value-of<GetAssociatedRecordsResponseErrorsItemCode>,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->identifier = $values['identifier'] ?? null;
        $this->code = $values['code'] ?? null;
        $this->message = $values['message'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
