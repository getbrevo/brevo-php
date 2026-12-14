<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * An automation workflow as an editable body, returned with `format=request`
 */
class AutomationWorkflowEditable extends JsonSerializableType
{
    /**
     * @var string $version The workflow's current version, also inside `request`
     */
    #[JsonProperty('version')]
    public string $version;

    /**
     * @var array<string, mixed> $request The body of `PUT /automation/workflows/{workflowId}`, with `version`, ready to edit. It keeps each send_email step's source `template_id`, so sending it back unchanged keeps the step's copy of the template.
     */
    #[JsonProperty('request'), ArrayType(['string' => 'mixed'])]
    public array $request;

    /**
     * @var array<string, AutomationWorkflowEditableTemplatesValue> $templates For each send_email step, keyed by its id in `request`: the email it sends
     */
    #[JsonProperty('templates'), ArrayType(['string' => AutomationWorkflowEditableTemplatesValue::class])]
    public array $templates;

    /**
     * @var array<AutomationWorkflowEditableUnsupportedItem> $unsupported Parts of the workflow the API cannot express. When not empty, the workflow can only be edited in the Brevo automation editor.
     */
    #[JsonProperty('unsupported'), ArrayType([AutomationWorkflowEditableUnsupportedItem::class])]
    public array $unsupported;

    /**
     * @var AutomationWorkflowEditablePreserved $preserved Stored settings that `request` does not show and that an update keeps
     */
    #[JsonProperty('preserved')]
    public AutomationWorkflowEditablePreserved $preserved;

    /**
     * @param array{
     *   version: string,
     *   request: array<string, mixed>,
     *   templates: array<string, AutomationWorkflowEditableTemplatesValue>,
     *   unsupported: array<AutomationWorkflowEditableUnsupportedItem>,
     *   preserved: AutomationWorkflowEditablePreserved,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->version = $values['version'];
        $this->request = $values['request'];
        $this->templates = $values['templates'];
        $this->unsupported = $values['unsupported'];
        $this->preserved = $values['preserved'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
