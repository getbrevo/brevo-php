<?php

namespace Brevo\Segments;

use Psr\Http\Client\ClientInterface;
use Brevo\Core\Client\RawClient;
use Brevo\Segments\Requests\ListSegmentsRequest;
use Brevo\Types\SegmentList;
use Brevo\Exceptions\BrevoException;
use Brevo\Exceptions\BrevoApiException;
use Brevo\Core\Json\JsonApiRequest;
use Brevo\Environments;
use Brevo\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Brevo\Segments\Requests\SegmentCreate;
use Brevo\Types\SegmentCreated;
use Brevo\Segments\Requests\ListSegmentFoldersRequest;
use Brevo\Types\SegmentFolderList;
use Brevo\Types\SegmentDetail;
use Brevo\Segments\Requests\SegmentReplace;
use Brevo\Segments\Requests\SegmentPatch;

class SegmentsClient implements SegmentsClientInterface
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
     * Returns the segments in your account, newest first by default. This endpoint returns metadata only: ID, name, folder, creation date, and last update date. To get a segment’s contact count and definition, use [Get segment details](https://developers.brevo.com/reference/get-segment).
     *
     * Example:
     * ```php
     * $client->segments->listSegments(
     *     new ListSegmentsRequest([]),
     * );
     * ```
     *
     * @param ListSegmentsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SegmentList
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function listSegments(ListSegmentsRequest $request = new ListSegmentsRequest(), ?array $options = null): ?SegmentList
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->offset != null) {
            $query['offset'] = $request->offset;
        }
        if ($request->sort != null) {
            $query['sort'] = $request->sort;
        }
        if ($request->segmentFolderId != null) {
            $query['segmentFolderId'] = $request->segmentFolderId;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "segments",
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
                return SegmentList::fromJson($json);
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
     * Create a segment from a definition, the rules that decide which contacts belong to it. The response returns the `id` of the new segment.
     *
     * Brevo counts the contacts in the background, so the response does not include the contact count or `countStatus`. To follow the count, use the new `id` with [Get segment details](https://developers.brevo.com/reference/get-segment). `countStatus` is `inProgress` right after creation, then `computed` once the count is ready.
     *
     * After a `504`, the segment may already exist, and a second create with the same name returns `duplicate_parameter`. Check [Get all segments](https://developers.brevo.com/reference/list-segments) before you try again.
     *
     * The request body has these fields:
     *
     * | Field | Required | Description |
     * |---|---|---|
     * | `name` | Yes | Length: 1 to 50 characters. Must be unique in the account, ignoring case. |
     * | `segmentFolderId` | No | The folder to create the segment in, from [Get all segment folders](https://developers.brevo.com/reference/list-segment-folders). Defaults to the default folder. |
     * | `definition` | Yes | The rules that decide which contacts are in the segment: a list of groups (`matchAny`), each with a list of conditions (`matchAll`). |
     *
     * To learn about the conditions, filters, and timeframes that a definition supports, with examples, see [Manage segments with the API](https://developers.brevo.com/docs/manage-segments-with-the-api).
     *
     * Example:
     * ```php
     * $client->segments->createSegment(
     *     new SegmentCreate([
     *         'name' => 'First name starts with Jo or Ja',
     *         'definition' => new SegmentDefinition([
     *             'matchAny' => [
     *                 new MatchAllGroup([
     *                     'matchAll' => [
     *                         Condition::contactAttribute(new ContactAttributeCondition([
     *                             'attribute' => 'FIRSTNAME',
     *                             'filter' => Filter::text(new FilterText([
     *                                 'operator' => TextValueOperator::Equals->value,
     *                             ])),
     *                         ])),
     *                     ],
     *                 ]),
     *             ],
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param SegmentCreate $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SegmentCreated
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function createSegment(SegmentCreate $request, ?array $options = null): ?SegmentCreated
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "segments",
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
                return SegmentCreated::fromJson($json);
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
     * Get the folders of your account, with the number of segments in each. Use a folder `id` as `segmentFolderId` to create a segment in it, move a segment to it, or list its segments.
     *
     * If the account has no default folder yet, this request creates it, named `My Segments`, as the Brevo app does. Folders cannot be created, renamed, or deleted through the API yet.
     *
     * Example:
     * ```php
     * $client->segments->listSegmentFolders(
     *     new ListSegmentFoldersRequest([]),
     * );
     * ```
     *
     * @param ListSegmentFoldersRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SegmentFolderList
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function listSegmentFolders(ListSegmentFoldersRequest $request = new ListSegmentFoldersRequest(), ?array $options = null): ?SegmentFolderList
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->offset != null) {
            $query['offset'] = $request->offset;
        }
        if ($request->sort != null) {
            $query['sort'] = $request->sort;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "segments/folders",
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
                return SegmentFolderList::fromJson($json);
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
     * Get the details of one segment: its name, folder, contact count, and rules. If the segment uses a condition built only in the Brevo app, the response does not include `definition`.
     *
     * `countStatus` is `computed`, `inProgress`, or `unavailable`. Brevo refreshes a missing or outdated count (older than 6 hours) in the background, so `inProgress` can appear together with the last known `contactCount`.
     *
     * To list the contacts of the segment, use [Get all the contacts](https://developers.brevo.com/reference/get-contacts) with the `segmentId` parameter.
     *
     * Example:
     * ```php
     * $client->segments->getSegment(
     *     1000000,
     * );
     * ```
     *
     * @param int $segmentId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SegmentDetail
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function getSegment(int $segmentId, ?array $options = null): ?SegmentDetail
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "segments/{$segmentId}",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return SegmentDetail::fromJson($json);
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
     * Replace the name and the whole definition of a segment. `name` and `definition` are required. Conditions that cannot be expressed with this API, for example ones built only in the Brevo app, are discarded.
     *
     * The segment stays in its folder unless you send `segmentFolderId`. Brevo recalculates the contact count.
     *
     * To change only the name or the folder, use [Update segment name or folder](https://developers.brevo.com/reference/update-segment-metadata).
     *
     * Example:
     * ```php
     * $client->segments->replaceSegment(
     *     1000000,
     *     new SegmentReplace([
     *         'name' => 'First name starts with Jo or Ja',
     *         'definition' => new SegmentDefinition([
     *             'matchAny' => [
     *                 new MatchAllGroup([
     *                     'matchAll' => [
     *                         Condition::contactAttribute(new ContactAttributeCondition([
     *                             'attribute' => 'FIRSTNAME',
     *                             'filter' => Filter::text(new FilterText([
     *                                 'operator' => TextValueOperator::Equals->value,
     *                             ])),
     *                         ])),
     *                     ],
     *                 ]),
     *             ],
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param int $segmentId
     * @param SegmentReplace $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function replaceSegment(int $segmentId, SegmentReplace $request, ?array $options = null): void
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "segments/{$segmentId}",
                    method: HttpMethod::PUT,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                return;
            }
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
     * Delete a segment permanently. This cannot be undone. Only the segment is deleted: its contacts are not deleted and stay in your account.
     *
     * Brevo does not check whether other segments, campaigns, or automations use the segment, and does not change them. A segment that is in use is still deleted, so review where it is used before you delete it.
     *
     * A delete is never refused because the segment is in use. It fails only for an invalid `segmentId` (`400`), a missing or invalid API key (`401`), a segment that does not exist (`404`), the rate limit (`429`), or a server error or timeout (`500`, `504`).
     *
     * After a `504`, the segment may already be deleted. If you try again and get `404`, the first request succeeded.
     *
     * Example:
     * ```php
     * $client->segments->deleteSegment(
     *     1000000,
     * );
     * ```
     *
     * @param int $segmentId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function deleteSegment(int $segmentId, ?array $options = null): void
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "segments/{$segmentId}",
                    method: HttpMethod::DELETE,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                return;
            }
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
     * Rename a segment, move it to another folder, or do both. Both `name` and `segmentFolderId` are optional, but at least one is required. This endpoint never changes the definition. To change the definition, use [Replace a segment](https://developers.brevo.com/reference/replace-segment).
     *
     * A request that changes nothing returns `204` and saves nothing.
     *
     * Example:
     * ```php
     * $client->segments->updateSegmentMetadata(
     *     1000000,
     *     new SegmentPatch([
     *         'name' => 'Buyers (October)',
     *     ]),
     * );
     * ```
     *
     * @param int $segmentId
     * @param SegmentPatch $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @throws BrevoException
     * @throws BrevoApiException
     */
    public function updateSegmentMetadata(int $segmentId, SegmentPatch $request = new SegmentPatch(), ?array $options = null): void
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "segments/{$segmentId}",
                    method: HttpMethod::PATCH,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                return;
            }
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
