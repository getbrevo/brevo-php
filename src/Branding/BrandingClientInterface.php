<?php

namespace Brevo\Branding;

use Brevo\Branding\Requests\UpdateBrandWebsiteRequest;
use Brevo\Branding\Types\UpdateBrandWebsiteResponse;
use Brevo\Branding\Types\GetBrandResponse;
use Brevo\Branding\Requests\UpdateBrandRequest;
use Brevo\Branding\Types\UpdateBrandResponse;
use Brevo\Branding\Requests\FetchBrandFromWebsiteRequest;
use Brevo\Branding\Types\FetchBrandFromWebsiteResponse;
use Brevo\Branding\Types\GetSocialIconsResponse;
use Brevo\Branding\Requests\UpsertSocialIconRequest;
use Brevo\Branding\Types\UpsertSocialIconResponse;

interface BrandingClientInterface
{
    /**
     * Save the website the account's brand kit belongs to. This only stores the website on the brand kit; it does not change the organization's own website and does not look anything up. To get a brand kit suggestion from a website, use `POST /branding/brand-fetch`.
     *
     * Example:
     * ```php
     * $client->branding->updateBrandWebsite(
     *     new UpdateBrandWebsiteRequest([
     *         'website' => 'acme.com',
     *     ]),
     * );
     * ```
     *
     * @param UpdateBrandWebsiteRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateBrandWebsiteResponse
     */
    public function updateBrandWebsite(UpdateBrandWebsiteRequest $request, ?array $options = null): ?UpdateBrandWebsiteResponse;

    /**
     * Get the account's brand kit (logo, colors, fonts and social links) and its website. Read it before building an email so the email uses the account's real logo, colors and fonts, and before changing the kit with `POST /branding/brand`.
     *
     * Example:
     * ```php
     * $client->branding->getBrand();
     * ```
     *
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetBrandResponse
     */
    public function getBrand(?array $options = null): ?GetBrandResponse;

    /**
     * Save the account's brand kit. This overwrites what is stored and refreshes the thumbnails of branded templates. Read the current kit first with `GET /branding/brand`. To change one part (for example only the colors), send that part with `partialUpdateField`. Never send a partial kit without `partialUpdateField`: everything left out would be erased.
     *
     * Example:
     * ```php
     * $client->branding->updateBrand(
     *     new UpdateBrandRequest([]),
     * );
     * ```
     *
     * @param UpdateBrandRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateBrandResponse
     */
    public function updateBrand(UpdateBrandRequest $request = new UpdateBrandRequest(), ?array $options = null): ?UpdateBrandResponse;

    /**
     * Look up a website and suggest a brand kit (logo, colors, fonts, social links). Nothing is saved: save the suggestion you want to keep with `POST /branding/brand`. Each new domain uses one of the account's limited lookups (about 5 per 7 days), so do not retry or try variants of the domain.
     *
     * Example:
     * ```php
     * $client->branding->fetchBrandFromWebsite(
     *     new FetchBrandFromWebsiteRequest([
     *         'website' => 'acme.com',
     *     ]),
     * );
     * ```
     *
     * @param FetchBrandFromWebsiteRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?FetchBrandFromWebsiteResponse
     */
    public function fetchBrandFromWebsite(FetchBrandFromWebsiteRequest $request, ?array $options = null): ?FetchBrandFromWebsiteResponse;

    /**
     * List the account's custom social icons. Their `id` is what a `custom-icon` social link in the brand kit refers to.
     *
     * Example:
     * ```php
     * $client->branding->getSocialIcons();
     * ```
     *
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetSocialIconsResponse
     */
    public function getSocialIcons(?array $options = null): ?GetSocialIconsResponse;

    /**
     * Add a custom social icon to the account, or update one when `id` is given. To show it in emails, add a `custom-icon` social link with its `id` through `POST /branding/brand`.
     *
     * Example:
     * ```php
     * $client->branding->upsertSocialIcon(
     *     new UpsertSocialIconRequest([
     *         'title' => 'Community forum',
     *         'thumbnailUrl' => 'https://img.mailinblue.com/1234/images/forum.png',
     *     ]),
     * );
     * ```
     *
     * @param UpsertSocialIconRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpsertSocialIconResponse
     */
    public function upsertSocialIcon(UpsertSocialIconRequest $request, ?array $options = null): ?UpsertSocialIconResponse;
}
