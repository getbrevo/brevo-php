<?php

namespace Brevo\CustomObjects\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\CustomObjects\Types\GetAssociatedRecordsRequestIdentifierType;

class GetAssociatedRecordsRequest extends JsonSerializableType
{
    /**
     * @var ?int $id Internal Brevo ID of the source record. Must be a positive integer. Provide exactly one of `id`, `ext_id`, `email` or `sms`.
     */
    public ?int $id;

    /**
     * @var ?string $extId External ID of the source record in your system. Provide exactly one of `id`, `ext_id`, `email` or `sms`.
     */
    public ?string $extId;

    /**
     * @var ?string $email Email address of the source contact. Only accepted when `object_type` is `contact`. Provide exactly one of `id`, `ext_id`, `email` or `sms`.
     */
    public ?string $email;

    /**
     * @var ?string $sms Phone number of the source contact, including the country code. It may be given with or without a leading `+`; percent-encode the `+` as `%2B`, because a literal `+` in a query string is read as a space. Only accepted when `object_type` is `contact`. Provide exactly one of `id`, `ext_id`, `email` or `sms`.
     */
    public ?string $sms;

    /**
     * @var ?value-of<GetAssociatedRecordsRequestIdentifierType> $identifierType How the values of `identifier` identify the source records. Use with `identifier`, instead of `id`, `ext_id`, `email` or `sms`. For a custom object type: `object_id` or `ext_id`. For `contact`: `contact_id`, `ext_id`, `email_id`, `phone_id`, `whatsapp_id` or `landline_number_id` (`object_id` is accepted as an alias of `contact_id`). Any other value for the `object_type` returns `400`.
     */
    public ?string $identifierType;

    /**
     * @var ?array<string> $identifier Source records to look up, as values of `identifier_type`. Repeat the parameter once per source record, for example `?identifier=crm-4471&identifier=crm-4472`. 1 to 50 values; more returns `400`. Required with `identifier_type`. Percent-encode each value, for example a `+` as `%2B`.
     */
    public ?array $identifier;

    /**
     * @var ?array<string> $type Restricts the response to the given associated object types. Repeat the parameter to request several types, for example `?type=contact&type=garage`. Maximum 5 types per call. Associations of every type are returned when omitted.
     */
    public ?array $type;

    /**
     * @var ?int $limit Number of records per page, from 1 to 100. Defaults to 20. Only used with `identifier_type`; ignored with `id`, `ext_id`, `email` or `sms`, which always return 20 records per page.
     */
    public ?int $limit = 20;

    /**
     * @var ?int $offset Number of records to skip before the first record of the page. Defaults to 0. Increase by the page size (20, or `limit` with `identifier_type`) to fetch the next page. With `identifier_type`, at most 10000.
     */
    public ?int $offset = 0;

    /**
     * @param array{
     *   id?: ?int,
     *   extId?: ?string,
     *   email?: ?string,
     *   sms?: ?string,
     *   identifierType?: ?value-of<GetAssociatedRecordsRequestIdentifierType>,
     *   identifier?: ?array<string>,
     *   type?: ?array<string>,
     *   limit?: ?int,
     *   offset?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->extId = $values['extId'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->sms = $values['sms'] ?? null;
        $this->identifierType = $values['identifierType'] ?? null;
        $this->identifier = $values['identifier'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
    }
}
