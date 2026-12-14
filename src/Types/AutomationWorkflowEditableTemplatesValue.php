<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class AutomationWorkflowEditableTemplatesValue extends JsonSerializableType
{
    /**
     * @var ?int $templateId The template the step sends (its copy)
     */
    #[JsonProperty('template_id')]
    public ?int $templateId;

    /**
     * @var ?string $name Left out when the template is missing
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $subject Left out when the template is missing
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?int $sourceTemplateId The template it was copied from, when known
     */
    #[JsonProperty('source_template_id')]
    public ?int $sourceTemplateId;

    /**
     * @param array{
     *   templateId?: ?int,
     *   name?: ?string,
     *   subject?: ?string,
     *   sourceTemplateId?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->templateId = $values['templateId'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->sourceTemplateId = $values['sourceTemplateId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
