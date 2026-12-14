<?php

namespace Brevo\CustomObjects;

use Psr\Http\Client\ClientInterface;
use Brevo\Core\Client\RawClient;
use Brevo\CustomObjects\Requests\UpsertrecordsRequest;
use Brevo\CustomObjects\Types\UpsertrecordsResponse;
use Brevo\Exceptions\BrevoException;
use Brevo\Exceptions\BrevoApiException;
use Brevo\Core\Json\JsonApiRequest;
use Brevo\Environments;
use Brevo\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Brevo\CustomObjects\Requests\GetrecordsRequest;
use Brevo\CustomObjects\Types\GetrecordsResponse;
use Brevo\CustomObjects\Requests\BatchDeleteObjectRecordsRequest;
use Brevo\CustomObjects\Types\BatchDeleteObjectRecordsResponse;
use Brevo\CustomObjects\Requests\GetAssociatedRecordsRequest;
use Brevo\CustomObjects\Types\GetAssociatedRecordsResponse;

class CustomObjectsClient implements CustomObjectsClientInterface
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * <Note title="Enterprise access only">Custom objects are only available to Enterprise plans.
     * This feature is in beta. These are subject to change.</Note>
     * Performs bulk create or update (upsert) operations for object records in a single asynchronous request. This endpoint is optimized for high-volume data imports and synchronization scenarios.
     *
     * **How Upsert Works:**
     * - **Create**: Omit `identifiers`, or provide only `ext_id` (if it doesn't already exist). A new record is created with a Brevo-generated `id`.
     * - **Update**: Provide `id` (Brevo internal ID) or an `ext_id` that already exists. The matching record is updated with the new attribute values.
     * - **Important:** `id` is for **updates only**. Providing an `id` that does not belong to an existing record will fail during async processing (the HTTP response will still be 202, but the record will be rejected in the background). To create a new record with a stable external reference, use `ext_id` instead.
     *
     * **Request Structure:**
     * Each object record in the `records` array can include:
     * - `identifiers`: Either `id` (internal Brevo ID) or `ext_id` (your external system ID) — required for updates. **Note:** use `id` (singular), not `ids`.
     * - `attributes`: Key-value pairs where each key is the attribute **key** (e.g., `company_name`), not the attribute label (e.g., "Company Name").
     * - `associations`: Controls linking and unlinking of associated records (optional). Each entry specifies:
     *     - `object_type`: The type of the associated object
     *     - `action`: `link` (default) to create the association, or `unlink` to remove it
     *     - `records`: The associated records to link or unlink (each identified by `ext_id` or `id`)
     *     - **Unlink is idempotent** — unlinking a non-existing association is a no-op (no error returned)
     *     - `link` and `unlink` actions can be submitted for the same `object_type` in a single record entry
     *     - Both associated records must already exist before a link can be created
     *
     * > **Common mistake:** Passing the attribute **label** (the display name you see in the UI) instead of the attribute **key** will cause the attribute to be silently ignored and the record may not be created as expected.
     *
     * **Asynchronous Processing:**
     * - Returns immediately with a `processId` (HTTP 202 Accepted)
     * - Use the processId to track status via the Get process API
     *
     * **API and Schema Limitations:**
     * - Max 1000 object records per request
     * - Max request body size: 1 MB
     * - Max 500 attributes per object record (matches the schema limit of 500 attributes per object)
     * - Unknown attribute keys are silently ignored (no error, no attribute creation)
     * - Max 10 association records per associated object-type in each record of the request. If you need more, send multiple requests.
     *
     * **Important Behaviors:**
     * - The object schema must be created before upserting records
     * - Unknown attribute keys are silently ignored (no error, no creation)
     * - Both associated object records must already exist before creating a link association
     * - Unlink operations are idempotent: attempting to unlink a non-existing association returns success
     * - `link` and `unlink` actions can be submitted for the same `object_type` in a single record entry
     * - Contact objects cannot be created via this endpoint
     * - For `category` and `multiple_category` attributes, pass the option **key** as the value (not the option label or option ID).
     * - The `id` identifier (internal Brevo ID) can only be used for **updating** existing records. To create new records, either omit identifiers (Brevo auto-generates an ID) or provide an `ext_id`.
     *
     * **Errors:**
     * - Make sure both object records exist before associating them, else the API will return an error.
     * - This route does not create objects. The object where the object records are upserted by this API must be created already else the API will return an error "invalid object type".
     *
     * Example:
     * ```php
     * $client->customObjects->upsertrecords(
     *     'vehicle',
     *     new UpsertrecordsRequest([
     *         'records' => [
     *             new UpsertrecordsRequestRecordsItem([
     *                 'associations' => [
     *                     new UpsertrecordsRequestRecordsItemAssociationsItem([
     *                         'objectType' => 'garage',
     *                         'action' => UpsertrecordsRequestRecordsItemAssociationsItemAction::Link->value,
     *                         'records' => [
     *                             new UpsertrecordsRequestRecordsItemAssociationsItemRecordsItem([
     *                                 'identifiers' => new UpsertrecordsRequestRecordsItemAssociationsItemRecordsItemIdentifiers([
     *                                     'id' => 435435,
     *                                 ]),
     *                             ]),
     *                         ],
     *                     ]),
     *                     new UpsertrecordsRequestRecordsItemAssociationsItem([
     *                         'objectType' => 'garage',
     *                         'action' => UpsertrecordsRequestRecordsItemAssociationsItemAction::Unlink->value,
     *                         'records' => [
     *                             new UpsertrecordsRequestRecordsItemAssociationsItemRecordsItem([
     *                                 'identifiers' => new UpsertrecordsRequestRecordsItemAssociationsItemRecordsItemIdentifiers([
     *                                     'extId' => 'old-garage-001',
     *                                 ]),
     *                             ]),
     *                         ],
     *                     ]),
     *                 ],
     *                 'attributes' => [
     *                     'make' => "Toyota",
     *                     'model' => "Camry",
     *                     'year' => 2020,
     *                     'engine_type' => "hybrid",
     *                 ],
     *                 'identifiers' => new UpsertrecordsRequestRecordsItemIdentifiers([
     *                     'extId' => 'VIN123',
     *                 ]),
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $objectType Object type for the records to upsert. Must be a previously created custom object type. Only lowercase alphanumeric characters and underscores are allowed (max 32 characters).
     * @param UpsertrecordsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpsertrecordsResponse
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function upsertrecords(string $objectType, UpsertrecordsRequest $request, ?array $options = null): ?UpsertrecordsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "objects/{$objectType}/batch/upsert",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return UpsertrecordsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new BrevoException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new BrevoException(message: $e->getMessage(), previous: $e);
        }
        throw new BrevoApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * <Note title="Enterprise access only">Custom objects are only available to Enterprise plans.
     * This feature is in beta. These are subject to change.</Note>
     * This API retrieves a list of object records along with their associated records and provides the total count of records for the specified object. **Note**: Contact as object type is not supported in this endpoint.
     *
     * Example:
     * ```php
     * $client->customObjects->getrecords(
     *     'vehicle',
     *     new GetrecordsRequest([
     *         'limit' => 1000000,
     *         'pageNum' => 1000000,
     *     ]),
     * );
     * ```
     *
     * @param string $objectType Object type for the records to retrieve. Must be a previously created custom object type. Contact as object type is not supported in this endpoint.
     * @param GetrecordsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetrecordsResponse
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function getrecords(string $objectType, GetrecordsRequest $request, ?array $options = null): ?GetrecordsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        $query['limit'] = $request->limit;
        $query['page_num'] = $request->pageNum;
        if ($request->sort != null) {
            $query['sort'] = $request->sort;
        }
        if ($request->association != null) {
            $query['association'] = $request->association;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "objects/{$objectType}/records",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GetrecordsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new BrevoException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new BrevoException(message: $e->getMessage(), previous: $e);
        }
        throw new BrevoApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Use this endpoint to delete multiple object records of the same object-type in one request.
     * The request is accepted and processed asynchronously. You can track the status of the deletion process using the returned **processId**.
     * **Limitations:** - Each request can contain up to **1000** object record identifiers - Either `ids` or `ext_ids` must be provided, but **not both** in the same request - Deletion of Brevo standard object records is not supported via this endpoint - If more records must be deleted, send multiple batch requests
     *
     * Example:
     * ```php
     * $client->customObjects->batchDeleteObjectRecords(
     *     'vehicle',
     *     new BatchDeleteObjectRecordsRequest([
     *         'identifiers' => new BatchDeleteObjectRecordsRequestIdentifiersIds([
     *             'ids' => [
     *                 1,
     *             ],
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $objectType Object type for the records to delete
     * @param BatchDeleteObjectRecordsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?BatchDeleteObjectRecordsResponse
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function batchDeleteObjectRecords(string $objectType, BatchDeleteObjectRecordsRequest $request = new BatchDeleteObjectRecordsRequest(), ?array $options = null): ?BatchDeleteObjectRecordsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "objects/{$objectType}/batch/delete",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return BatchDeleteObjectRecordsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new BrevoException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new BrevoException(message: $e->getMessage(), previous: $e);
        }
        throw new BrevoApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * <Note title="Enterprise access only">Custom objects are only available to Enterprise plans.
     * This feature is in beta. These are subject to change.</Note>
     * Returns the records associated with one source record, or with up to 50 source records of the same object type in a single call. Associations of every type are returned together in one paginated list, ordered by association creation time with the most recently created association first.
     *
     * **Identifying the source record**
     * Provide exactly one of `id`, `ext_id`, `email` or `sms`. Passing none of them, or more than one, returns `400`. `email` and `sms` are only accepted when `object_type` is `contact`; using either with any other object type returns `400`.
     *
     * **Looking up several source records in one call**
     * Use `identifier_type` with `identifier` instead of `id`, `ext_id`, `email` or `sms`. Repeat `identifier` once per source record, up to 50 values, for example `?identifier_type=ext_id&identifier=crm-4471&identifier=crm-4472`. Combining `identifier_type` or `identifier` with `id`, `ext_id`, `email` or `sms` returns `400`.
     * - `identifier_type` for a custom object type: `object_id` or `ext_id`.
     * - `identifier_type` for `contact`: `contact_id`, `ext_id`, `email_id`, `phone_id`, `whatsapp_id` or `landline_number_id`. `object_id` is also accepted, as an alias of `contact_id`.
     * - The associated records of every source record come back together in one list, newest association first. Each item has a `source` naming the identifier it belongs to, exactly as you sent it.
     * - An identifier that matches no record, or is not a valid value for `identifier_type`, does not fail the call. It is listed in `errors` with a `code` (`not_found`, `invalid_identifier` or `duplicate_identifier`) and the other identifiers are still answered. The response is `200` even when no identifier matches a record.
     * - An identifier sent several times with the same spelling is used once. Two different spellings of the same record (for example `7` and `07` as `object_id`, or an email address in different letter case) return the record's associations under the first one; the next ones are listed in `errors` as `duplicate_identifier`.
     * - Email addresses are matched without regard to letter case. Phone numbers must include the country code, with or without a leading `+` or `00`; spaces, dots, dashes and parentheses are ignored.
     * - Percent-encode every `identifier` value. In particular, send a `+` as `%2B`: a literal `+` in a query string is read as a space, so `identifier=jane+news@example.com` looks up `jane news@example.com` and comes back `not_found`. Send `identifier=jane%2Bnews@example.com` instead.
     * - This lookup is being rolled out progressively. Until it is enabled for your account, `identifier_type`, `identifier` and `limit` are ignored, so a request that relies on them returns `400`. Contact your account manager to have it enabled.
     *
     * **Object types**
     * Use the object type exactly as it is defined in your account, for example `vehicle` for a custom object of that name, or `contact` for contacts. An object type that does not exist in your account returns `400`.
     *
     * **Filtering by associated object type**
     * Use `type` to restrict the response to one or more associated object types, for example `?type=contact&type=garage`. Up to 5 types can be requested per call; more returns `400`. When `type` is omitted, associations of every type are returned.
     *
     * **Pagination**
     * With `id`, `ext_id`, `email` or `sms`, results are returned 20 per page. This page size is fixed and `limit` is ignored. Increase `offset` by 20 to walk through the pages until `has_more` is `false`.
     * With `identifier_type`, set the page size with `limit`, from 1 to 100 (default 20), and increase `offset` by `limit` to walk through the pages until `has_more` is `false`. `offset` can be at most 10000.
     * In both cases, an `offset` beyond the last record returns an empty `items` array with `has_more` set to `false`.
     *
     * **Working with contacts**
     * - `contact` is supported both as the source `object_type` and as an associated object type.
     * - An `id`, `ext_id`, `email` or `sms` that matches no contact returns `404`. With `identifier_type`, it is listed in `errors` as `not_found` instead.
     * - If several contacts share the same `ext_id`, `email` or `sms`, identify the contact by `id` to be sure of which one is used.
     * - Contacts returned in `items` carry all of the contact's attributes, with attribute keys in lowercase — `email`, `first_name`, `last_name`, `sms`, `ext_id`, and any other contact attribute lowercased.
     * - For contacts, `ext_id`, `created_at` and `updated_at` are not returned on `object`. A contact's external ID is available as `attributes.ext_id` when it is set.
     *
     * Example:
     * ```php
     * $client->customObjects->getAssociatedRecords(
     *     'vehicle',
     *     new GetAssociatedRecordsRequest([
     *         'id' => 16789,
     *         'extId' => '507f1f77bc',
     *         'email' => 'jane.doe@example.com',
     *         'sms' => '33612345678',
     *         'limit' => 100,
     *         'offset' => 0,
     *     ]),
     * );
     * ```
     *
     * @param string $objectType Object type of the source record, exactly as defined in your account. Accepts any object type defined in the account, for example a custom object type or `contact`.
     * @param GetAssociatedRecordsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAssociatedRecordsResponse
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function getAssociatedRecords(string $objectType, GetAssociatedRecordsRequest $request = new GetAssociatedRecordsRequest(), ?array $options = null): ?GetAssociatedRecordsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->id != null) {
            $query['id'] = $request->id;
        }
        if ($request->extId != null) {
            $query['ext_id'] = $request->extId;
        }
        if ($request->email != null) {
            $query['email'] = $request->email;
        }
        if ($request->sms != null) {
            $query['sms'] = $request->sms;
        }
        if ($request->identifierType != null) {
            $query['identifier_type'] = $request->identifierType;
        }
        if ($request->identifier != null) {
            $query['identifier'] = $request->identifier;
        }
        if ($request->type != null) {
            $query['type'] = $request->type;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->offset != null) {
            $query['offset'] = $request->offset;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "objects/{$objectType}/associated-records",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GetAssociatedRecordsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new BrevoException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new BrevoException(message: $e->getMessage(), previous: $e);
        }
        throw new BrevoApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
