<?php

namespace Brevo\EmailEditor\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\EmailEditor\Types\ConvertHtmlRequestFormat;

class ConvertHtmlRequest extends JsonSerializableType
{
    /**
     * @var string $html The email HTML to convert. Must not be blank; at most 2 MiB. The whole request body is limited to 5 MiB.
     */
    #[JsonProperty('html')]
    public string $html;

    /**
     * @var ?bool $normalize Rewrite the HTML into shapes the converter understands before converting it. Defaults to `true`; leave it on unless the HTML must be converted as written. HTML larger than 128 KiB is never normalized; `normalizer.warning` then says so.
     */
    #[JsonProperty('normalize')]
    public ?bool $normalize;

    /**
     * @var ?value-of<ConvertHtmlRequestFormat> $format Shape of `design` in the response. `json` (default) returns an object that can be passed unmodified as `newsletterContent` to `POST /smtp/template/user-templates` or `PUT /smtp/template/user-templates/{templateId}`. `yaml` returns the same design as a YAML string, easier to read but not accepted by those endpoints. To save HTML as a template, send it as `html` to those endpoints instead of copying `design`.
     */
    #[JsonProperty('format')]
    public ?string $format;

    /**
     * @var ?string $subject Email subject stored on the design
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $name Template name stored on the design
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @param array{
     *   html: string,
     *   normalize?: ?bool,
     *   format?: ?value-of<ConvertHtmlRequestFormat>,
     *   subject?: ?string,
     *   name?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->html = $values['html'];
        $this->normalize = $values['normalize'] ?? null;
        $this->format = $values['format'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->name = $values['name'] ?? null;
    }
}
