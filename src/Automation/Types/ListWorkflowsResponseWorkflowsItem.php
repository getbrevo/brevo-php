<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class ListWorkflowsResponseWorkflowsItem extends JsonSerializableType
{
    /**
     * @var ?int $id ID of the automation, for `GET /automation/workflows/{workflowId}` and `PUT /automation/workflows/{workflowId}`
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?string $name Name of the automation, as shown in Brevo
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $status active, pause, or inactive (a draft or a stopped automation)
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   id?: ?int,
     *   name?: ?string,
     *   status?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->status = $values['status'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
