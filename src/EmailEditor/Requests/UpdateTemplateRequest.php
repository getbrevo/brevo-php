<?php

namespace Brevo\EmailEditor\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\EmailEditor\Types\UpdateTemplateRequestLocale;
use Brevo\Core\Types\ArrayType;

class UpdateTemplateRequest extends JsonSerializableType
{
    /**
     * @var ?string $name New name of the template, as shown in the templates list. Up to 100 characters, no HTML. Cannot be empty.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $subject New subject line of the template
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $previewText New preview text (pre-header) shown next to the subject in the inbox
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var ?int $senderId ID of a sender of the account (see `GET /senders`)
     */
    #[JsonProperty('senderId')]
    public ?int $senderId;

    /**
     * @var ?string $senderName New name shown as the sender. An empty value resets it to the account's default sender name.
     */
    #[JsonProperty('senderName')]
    public ?string $senderName;

    /**
     * @var ?value-of<UpdateTemplateRequestLocale> $locale Locale of the editor for this template
     */
    #[JsonProperty('locale')]
    public ?string $locale;

    /**
     * @var ?array<string, mixed> $newsletterContent New design of the template in the drag-and-drop editor format, as returned by the HTML conversion. It replaces the whole design, so send the complete design, not only the changed blocks. Pass it unmodified: the design is not validated or repaired. Only for drag-and-drop templates without an A/B test or multiple languages. Cannot be sent with `html`; to save email HTML, send it in `html` instead.
     */
    #[JsonProperty('newsletterContent'), ArrayType(['string' => 'mixed'])]
    public ?array $newsletterContent;

    /**
     * @var ?string $html Email HTML to save as the template design. It is converted to a drag-and-drop design exactly like the HTML conversion (`POST /smtp/template/convert-html`), and that design replaces the whole design exactly like `newsletterContent`, with the same restrictions. At most 2 MiB, and not only whitespace. Cannot be sent with `newsletterContent`. The reply then has `conversion`.
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var ?bool $normalize Only used with `html`. Rewrite the HTML into shapes the converter understands before converting it, as the HTML conversion does. Defaults to `true`; leave it on unless the HTML must be converted as written.
     */
    #[JsonProperty('normalize')]
    public ?bool $normalize;

    /**
     * @param array{
     *   name?: ?string,
     *   subject?: ?string,
     *   previewText?: ?string,
     *   senderId?: ?int,
     *   senderName?: ?string,
     *   locale?: ?value-of<UpdateTemplateRequestLocale>,
     *   newsletterContent?: ?array<string, mixed>,
     *   html?: ?string,
     *   normalize?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->senderId = $values['senderId'] ?? null;
        $this->senderName = $values['senderName'] ?? null;
        $this->locale = $values['locale'] ?? null;
        $this->newsletterContent = $values['newsletterContent'] ?? null;
        $this->html = $values['html'] ?? null;
        $this->normalize = $values['normalize'] ?? null;
    }
}
