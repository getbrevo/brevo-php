<?php

namespace Brevo\Branding\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class FetchBrandFromWebsiteRequest extends JsonSerializableType
{
    /**
     * @var string $website Website to look up, for example `acme.com`. It is reduced to a host name and must end in a real top-level domain.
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
