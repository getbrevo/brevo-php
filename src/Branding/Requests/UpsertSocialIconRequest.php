<?php

namespace Brevo\Branding\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class UpsertSocialIconRequest extends JsonSerializableType
{
    /**
     * @var ?string $id ID of an existing custom icon to update. Leave it out to add a new icon.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var string $title Name of the icon. 1 to 50 letters, digits, spaces, `_` or `-`, starting with a letter or digit.
     */
    #[JsonProperty('title')]
    public string $title;

    /**
     * @var string $thumbnailUrl URL of the icon image. It is shown in the account's emails.
     */
    #[JsonProperty('thumbnailUrl')]
    public string $thumbnailUrl;

    /**
     * @param array{
     *   title: string,
     *   thumbnailUrl: string,
     *   id?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'] ?? null;
        $this->title = $values['title'];
        $this->thumbnailUrl = $values['thumbnailUrl'];
    }
}
