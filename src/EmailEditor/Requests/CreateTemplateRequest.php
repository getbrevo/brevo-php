<?php

namespace Brevo\EmailEditor\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\EmailEditor\Types\CreateTemplateRequestType;
use Brevo\EmailEditor\Types\CreateTemplateRequestLocale;
use Brevo\Core\Types\ArrayType;

class CreateTemplateRequest extends JsonSerializableType
{
    /**
     * @var string $name Name of the template, as shown in the templates list. Up to 100 characters, no HTML.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?value-of<CreateTemplateRequestType> $type Kind of template to create. `template` for a campaign template, `automation_template` for an automation template. Defaults to `automation_template` when omitted.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $subject Subject line of the template
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $previewText Preview text (pre-header) shown next to the subject in the inbox
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var ?int $senderId ID of a sender of the account (see `GET /senders`). When omitted, the sender is set later in the editor; a template needs a sender before it can be sent.
     */
    #[JsonProperty('senderId')]
    public ?int $senderId;

    /**
     * @var ?string $senderName Name shown as the sender. Defaults to the account's default sender name.
     */
    #[JsonProperty('senderName')]
    public ?string $senderName;

    /**
     * @var ?value-of<CreateTemplateRequestLocale> $locale Locale of the editor for this template. Defaults to `en`.
     */
    #[JsonProperty('locale')]
    public ?string $locale;

    /**
     * @var ?array<string, mixed> $newsletterContent Design of the template in the drag-and-drop editor format, as returned by the HTML conversion. Pass it unmodified: the design is not validated or repaired. Cannot be sent with `html`; to save email HTML, send it in `html` instead. When both are omitted, an empty drag-and-drop template is created.
     */
    #[JsonProperty('newsletterContent'), ArrayType(['string' => 'mixed'])]
    public ?array $newsletterContent;

    /**
     * @var ?string $html Email HTML to save as the template design. It is converted to a drag-and-drop design exactly like the HTML conversion (`POST /smtp/template/convert-html`), then saved as if that design had been sent in `newsletterContent`. At most 2 MiB, and not only whitespace. Cannot be sent with `newsletterContent`. The reply then has `conversion`.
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
     *   name: string,
     *   type?: ?value-of<CreateTemplateRequestType>,
     *   subject?: ?string,
     *   previewText?: ?string,
     *   senderId?: ?int,
     *   senderName?: ?string,
     *   locale?: ?value-of<CreateTemplateRequestLocale>,
     *   newsletterContent?: ?array<string, mixed>,
     *   html?: ?string,
     *   normalize?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->type = $values['type'] ?? null;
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
