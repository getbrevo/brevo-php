<?php

namespace Brevo\TransactionalEmails\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class SendTransacEmailRequestMessageVersionsItemBccItem extends JsonSerializableType
{
    /**
     * @var ?bool $contactPixelTrackingConsent Consent of the recipient in bcc for open (pixel) and click tracking, resolved by the sender at send time. Considered only if the per-contact pixel tracking consent feature is enabled for your account. Pass `true` if this recipient has consented to open and click tracking, in which case the open pixel and tracked links identify the recipient. Pass `false` to anonymise the open and click events (counted in aggregate statistics only). If it is not passed, the recipient is treated as unknown consent status and the email is still sent (the open and click are anonymised unless your account tracks unknown-consent contacts). A value other than `true`/`false` is rejected. Ignored when the feature is not enabled for your account.
     */
    #[JsonProperty('contactPixelTrackingConsent')]
    public ?bool $contactPixelTrackingConsent;

    /**
     * @var string $email BCC recipient email address
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var ?string $name Display name of the BCC recipient. Maximum length is 70 characters.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?bool $removeTrackingPixel Pass `true` to send the recipient in bcc no open pixel, so no open is recorded for them, not even in aggregate statistics. Only available to Enterprise plans: for other accounts the field is accepted but ignored. Considered only if the recipient is not tracked: `contactPixelTrackingConsent` is `false`, or not passed and your account does not track unknown-consent contacts. Click tracking is unchanged. If `false` or not passed, the open pixel is added as usual. A value other than `true`/`false` is rejected.
     */
    #[JsonProperty('removeTrackingPixel')]
    public ?bool $removeTrackingPixel;

    /**
     * @param array{
     *   email: string,
     *   contactPixelTrackingConsent?: ?bool,
     *   name?: ?string,
     *   removeTrackingPixel?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->contactPixelTrackingConsent = $values['contactPixelTrackingConsent'] ?? null;
        $this->email = $values['email'];
        $this->name = $values['name'] ?? null;
        $this->removeTrackingPixel = $values['removeTrackingPixel'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
