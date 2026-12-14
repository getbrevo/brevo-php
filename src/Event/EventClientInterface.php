<?php

namespace Brevo\Event;

use Brevo\Event\Requests\GetEventsRequest;
use Brevo\Types\GetEventsList;
use Brevo\Event\Requests\CreateEventRequest;
use Brevo\Event\Requests\CreateBatchEventsRequest;
use Brevo\Types\BatchAcceptedResponse;

interface EventClientInterface
{
    /**
     * <Note>
     * This endpoint currently only supports custom events.
     * </Note>
     *
     * Retrieve a list of events filtered by various criteria.
     *
     * Example:
     * ```php
     * $client->event->getEvents(
     *     new GetEventsRequest([]),
     * );
     * ```
     *
     * @param GetEventsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetEventsList
     */
    public function getEvents(GetEventsRequest $request = new GetEventsRequest(), ?array $options = null): ?GetEventsList;

    /**
     * Create an event to track a contact's interaction. Events created with this endpoint are stored as custom events, including events named `cart_updated`, `cart_deleted` or `order_completed`, so they don't trigger ecommerce automations such as abandoned cart. To send ecommerce cart events, activate the ecommerce app and use the Brevo tracker or the [trackEvent endpoint](/docs/track-custom-events-rest).
     *
     * Example:
     * ```php
     * $client->event->createEvent(
     *     new CreateEventRequest([
     *         'eventName' => 'video_played',
     *         'identifiers' => new CreateEventRequestIdentifiers([]),
     *     ]),
     * );
     * ```
     *
     * @param CreateEventRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     */
    public function createEvent(CreateEventRequest $request, ?array $options = null): void;

    /**
     * Create multiple events to track contacts' interactions in a single request. Events created with this endpoint are stored as custom events, including events named `cart_updated`, `cart_deleted` or `order_completed`, so they don't trigger ecommerce automations such as abandoned cart. To send ecommerce cart events, activate the ecommerce app and use the Brevo tracker or the [trackEvent endpoint](/docs/track-custom-events-rest).
     *
     * Example:
     * ```php
     * $client->event->createBatchEvents(
     *     new CreateBatchEventsRequest([
     *         'events' => [
     *             new CreateBatchEventsRequestEventsItem([
     *                 'eventName' => 'order_created',
     *                 'identifiers' => new CreateBatchEventsRequestEventsItemIdentifiers([]),
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param CreateBatchEventsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?BatchAcceptedResponse
     */
    public function createBatchEvents(CreateBatchEventsRequest $request, ?array $options = null): ?BatchAcceptedResponse;
}
