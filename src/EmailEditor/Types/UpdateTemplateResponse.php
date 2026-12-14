<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class UpdateTemplateResponse extends JsonSerializableType
{
    /**
     * @var int $id ID of the updated template. It opens in the editor at `https://app.brevo.com/templates/email/edit/{id}`
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var ?string $thumbnailUrl URL of the template thumbnail. Only returned for `automation_template`. When the design changed, the new thumbnail can take a minute to appear.
     */
    #[JsonProperty('thumbnailUrl')]
    public ?string $thumbnailUrl;

    /**
     * @var ?UpdateTemplateResponseSender $sender Sender stored on the template. Only returned when the template has a sender.
     */
    #[JsonProperty('sender')]
    public ?UpdateTemplateResponseSender $sender;

    /**
     * @var ?UpdateTemplateResponseConversion $conversion How `html` was converted. Only returned when `html` was sent. `normalizer.dropped` and `notKept` explain most of what was left out; `lost` is the safety net that catches anything else.
     */
    #[JsonProperty('conversion')]
    public ?UpdateTemplateResponseConversion $conversion;

    /**
     * @param array{
     *   id: int,
     *   thumbnailUrl?: ?string,
     *   sender?: ?UpdateTemplateResponseSender,
     *   conversion?: ?UpdateTemplateResponseConversion,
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
