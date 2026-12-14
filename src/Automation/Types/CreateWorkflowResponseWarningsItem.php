<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class CreateWorkflowResponseWarningsItem extends JsonSerializableType
{
    /**
     * @var ?string $path Where the problem is, for example steps[1].send_email.template_id or triggers[0]
     */
    #[JsonProperty('path')]
    public ?string $path;

    /**
     * @var ?string $code template_inactive, template_no_sender, reentry_recommended, event_data_unavailable, list_name_replaced, segment_name_replaced, unicode_needed or us_compliance_off
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var ?string $message What the warning means and how to resolve it
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?int $templateId The template concerned (template warnings only)
     */
    #[JsonProperty('template_id')]
    public ?int $templateId;

    /**
     * @param array{
     *   path?: ?string,
     *   code?: ?string,
     *   message?: ?string,
     *   templateId?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->path = $values['path'] ?? null;
        $this->code = $values['code'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->templateId = $values['templateId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
