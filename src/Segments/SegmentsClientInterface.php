<?php

namespace Brevo\Segments;

use Brevo\Segments\Requests\ListSegmentsRequest;
use Brevo\Types\SegmentList;
use Brevo\Segments\Requests\SegmentCreate;
use Brevo\Types\SegmentCreated;
use Brevo\Segments\Requests\ListSegmentFoldersRequest;
use Brevo\Types\SegmentFolderList;
use Brevo\Types\SegmentDetail;
use Brevo\Segments\Requests\SegmentReplace;
use Brevo\Segments\Requests\SegmentPatch;

interface SegmentsClientInterface
{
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
     */
    public function listSegments(ListSegmentsRequest $request = new ListSegmentsRequest(), ?array $options = null): ?SegmentList;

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
     */
    public function createSegment(SegmentCreate $request, ?array $options = null): ?SegmentCreated;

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
     */
    public function listSegmentFolders(ListSegmentFoldersRequest $request = new ListSegmentFoldersRequest(), ?array $options = null): ?SegmentFolderList;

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
     */
    public function getSegment(int $segmentId, ?array $options = null): ?SegmentDetail;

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
     */
    public function replaceSegment(int $segmentId, SegmentReplace $request, ?array $options = null): void;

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
     */
    public function deleteSegment(int $segmentId, ?array $options = null): void;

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
     */
    public function updateSegmentMetadata(int $segmentId, SegmentPatch $request = new SegmentPatch(), ?array $options = null): void;
}
