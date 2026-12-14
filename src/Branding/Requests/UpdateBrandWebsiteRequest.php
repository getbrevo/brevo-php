<?php

namespace Brevo\Branding\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class UpdateBrandWebsiteRequest extends JsonSerializableType
{
    /**
     * @var string $website Website the brand kit belongs to, for example `acme.com` or `https://www.acme.com`. It is reduced to a host name and must end in a real top-level domain. An empty string clears the website.
     */
    #[JsonProperty('website')]
    public string $website;

    /**
     * @param array{
     *   website: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->website = $values['website'];
    }
}
