<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class CreateTemplateResponse extends JsonSerializableType
{
    /**
     * @var int $id ID of the created template. It opens in the editor at `https://app.brevo.com/templates/email/edit/{id}`
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var ?string $thumbnailUrl URL of the template thumbnail. Only returned for `automation_template`.
     */
    #[JsonProperty('thumbnailUrl')]
    public ?string $thumbnailUrl;

    /**
     * @var ?CreateTemplateResponseSender $sender Sender stored on the template. Only returned when the template has a sender.
     */
    #[JsonProperty('sender')]
    public ?CreateTemplateResponseSender $sender;

    /**
     * @var ?CreateTemplateResponseConversion $conversion How `html` was converted. Only returned when `html` was sent. `normalizer.dropped` and `notKept` explain most of what was left out; `lost` is the safety net that catches anything else.
     */
    #[JsonProperty('conversion')]
    public ?CreateTemplateResponseConversion $conversion;

    /**
     * @param array{
     *   id: int,
     *   thumbnailUrl?: ?string,
     *   sender?: ?CreateTemplateResponseSender,
     *   conversion?: ?CreateTemplateResponseConversion,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->thumbnailUrl = $values['thumbnailUrl'] ?? null;
        $this->sender = $values['sender'] ?? null;
        $this->conversion = $values['conversion'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
