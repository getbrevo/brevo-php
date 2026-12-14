<?php

namespace Brevo\Automation\Requests;

use Brevo\Core\Json\JsonSerializableType;

class GetWorkflowRequest extends JsonSerializableType
{
    /**
     * @var ?'request' $format `request` returns the workflow as an editable body for `PUT /automation/workflows/{workflowId}` (`version`, `request`, `templates`, `unsupported`, `preserved`) instead of the read view.
     */
    public ?string $format;

    /**
     * @param array{
     *   format?: ?'request',
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->format = $values['format'] ?? null;
    }
}
