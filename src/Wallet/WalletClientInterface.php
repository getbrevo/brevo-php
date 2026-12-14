<?php

namespace Brevo\Wallet;

use Brevo\Types\WalletPassInstallUrl;
use Brevo\Wallet\Requests\WalletPassRedeemRequest;
use Brevo\Types\WalletPassRedeemResponse;

interface WalletClientInterface
{
    /**
     * Generate a wallet installation URL for a specific contact. The returned URL points to the pass installation page and encodes the pass, contact and organization identifiers as an encrypted token, so it can be shared with the contact (email, SMS, QR code, ...) to add the pass to their Apple Wallet or Google Wallet.
     *
     * Example:
     * ```php
     * $client->wallet->getWalletPassInstallUrl(
     *     'passId',
     *     1000000,
     * );
     * ```
     *
     * @param string $passId Pass ID. The unique identifier of the wallet pass for which to generate an installation URL.
     * @param int $contactId The Brevo contact ID the installation URL is generated for.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WalletPassInstallUrl
     */
    public function getWalletPassInstallUrl(string $passId, int $contactId, ?array $options = null): ?WalletPassInstallUrl;

    /**
     * Record that a wallet pass installation was scanned or redeemed. This issues a `wallet_pass_scanned` event that can trigger automations and update contact segments (for example to track store visits, event attendance or loyalty check-ins). The request body is optional; any details supplied (location, amount spent, event tag, custom data) are carried on the event.
     *
     * Example:
     * ```php
     * $client->wallet->redeemWalletPass(
     *     'installationId',
     *     new WalletPassRedeemRequest([]),
     * );
     * ```
     *
     * @param string $installationId Installation ID. The unique identifier of the pass installation being redeemed (as issued when the contact added the pass to their wallet).
     * @param WalletPassRedeemRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WalletPassRedeemResponse
     */
    public function redeemWalletPass(string $installationId, WalletPassRedeemRequest $request = new WalletPassRedeemRequest(), ?array $options = null): ?WalletPassRedeemResponse;
}
