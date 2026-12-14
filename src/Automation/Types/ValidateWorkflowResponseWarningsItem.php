<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class ValidateWorkflowResponseWarningsItem extends JsonSerializableType
{
    /**
     * @var ?string $path
     */
    #[JsonProperty('path')]
    public ?string $path;

    /**
     * @var ?string $code
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var ?string $message
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?int $templateId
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
