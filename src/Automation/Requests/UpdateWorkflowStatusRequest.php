<?php

namespace Brevo\Automation\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Automation\Types\UpdateWorkflowStatusRequestStatus;
use Brevo\Core\Json\JsonProperty;

class UpdateWorkflowStatusRequest extends JsonSerializableType
{
    /**
     * @var value-of<UpdateWorkflowStatusRequestStatus> $status active starts the automation for real contacts; pause stops new contacts from entering while the contacts already in it continue; inactive stops it, and every contact still in it leaves the automation
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @param array{
     *   status: value-of<UpdateWorkflowStatusRequestStatus>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->status = $values['status'];
    }
}
