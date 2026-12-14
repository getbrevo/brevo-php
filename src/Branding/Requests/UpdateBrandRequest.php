<?php

namespace Brevo\Branding\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Branding\Types\UpdateBrandRequestPartialUpdateField;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;
use Brevo\Branding\Types\UpdateBrandRequestFontsItem;
use Brevo\Branding\Types\UpdateBrandRequestSocialMediaLinksItem;

class UpdateBrandRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<UpdateBrandRequestPartialUpdateField> $partialUpdateField The one part of the kit to change: `logo`, `colors`, `socialMediaLinks` or `fonts`. Only that field is saved and the rest of the kit is kept. Set it whenever only one part changes. Leave it out only to replace the whole kit,: logo, colors and fonts that are not sent are emptied, and social links are removed.
     */
    #[JsonProperty('partialUpdateField')]
    public ?string $partialUpdateField;

    /**
     * @var ?string $logo URL of the logo image, or an empty string for no logo
     */
    #[JsonProperty('logo')]
    public ?string $logo;

    /**
     * @var ?array<string> $colors Brand colors. Each one exactly `#RRGGBB` (six hex digits, for example `#FF6A00`); `#FFF` or `rgb(...)` is refused.
     */
    #[JsonProperty('colors'), ArrayType(['string'])]
    public ?array $colors;

    /**
     * @var ?array<UpdateBrandRequestFontsItem> $fonts Brand fonts. Each item is `{name, role, type, fallback?, id?}`. `role` is `paragraph` or `headings`. `type` is `standard`, `webfont` or `custom`. A `standard` font's `name` must be one of Arial, Arial Black, Comic Sans MS, Courier New, Georgia, Impact, Lucida Sans Unicode, Palatino, Tahoma, Times New Roman, Trebuchet MS, Verdana. A `webfont` must be in Brevo's web font list. `webfont` and `custom` fonts need a `fallback` from the standard list; a `custom` font needs the `id` of a font uploaded to the account.
     */
    #[JsonProperty('fonts'), ArrayType([UpdateBrandRequestFontsItem::class])]
    public ?array $fonts;

    /**
     * @var ?array<UpdateBrandRequestSocialMediaLinksItem> $socialMediaLinks Social links. Each item is `{name, url, id?}`. `name` is one of facebook, twitter, youtube, instagram, linkedin, gplus, flickr, pinterest, vimeo, website, xing, archello, apple-music, bandcamp, deezer, discord, github, goodreads, houzz, line, medium, messenger, mixcloud, reddit, rss, skype, snapchat, soundcloud, spotify, telegram, tiktok, tripadvisor, whatsapp, link, wordpress, twitch, or `custom-icon` (which needs the `id` of an existing custom icon, see `GET /branding/social-icons`). `url` is an `http(s)://` link, a `mailto:` address or a `tel:` number.
     */
    #[JsonProperty('socialMediaLinks'), ArrayType([UpdateBrandRequestSocialMediaLinksItem::class])]
    public ?array $socialMediaLinks;

    /**
     * @param array{
     *   partialUpdateField?: ?value-of<UpdateBrandRequestPartialUpdateField>,
     *   logo?: ?string,
     *   colors?: ?array<string>,
     *   fonts?: ?array<UpdateBrandRequestFontsItem>,
     *   socialMediaLinks?: ?array<UpdateBrandRequestSocialMediaLinksItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->partialUpdateField = $values['partialUpdateField'] ?? null;
        $this->logo = $values['logo'] ?? null;
        $this->colors = $values['colors'] ?? null;
        $this->fonts = $values['fonts'] ?? null;
        $this->socialMediaLinks = $values['socialMediaLinks'] ?? null;
    }
}
