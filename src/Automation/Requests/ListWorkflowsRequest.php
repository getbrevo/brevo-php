<?php

namespace Brevo\Automation\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Automation\Types\ListWorkflowsRequestStatus;

class ListWorkflowsRequest extends JsonSerializableType
{
    /**
     * @var ?string $name Optional. Part of the automation's name, case-insensitive (for example "welcome" finds "Welcome series"). A value made only of digits also matches the automation with that ID. 1 to 255 characters.
     */
    public ?string $name;

    /**
     * @var ?value-of<ListWorkflowsRequestStatus> $status Optional. Only automations with this status. active, pause, or inactive (a draft or a stopped automation).
     */
    public ?string $status;

    /**
     * @var ?int $limit Optional. Number of automations to return, 1 to 100 (default 50). If `total_workflows_count` is larger than the number returned, page with `offset` or narrow with `name`.
     */
    public ?int $limit;

    /**
     * @var ?int $offset Optional. Number of matching automations to skip, for paging with `limit`.
     */
    public ?int $offset;

    /**
     * @var ?string $triggerTypes Optional. Comma-separated object types that start the automation, as the Brevo automation list filters them (`contacts` for automations on contacts). Usually leave it out.
     */
    public ?string $triggerTypes;

    /**
     * @param array{
     *   name?: ?string,
     *   status?: ?value-of<ListWorkflowsRequestStatus>,
     *   limit?: ?int,
     *   offset?: ?int,
     *   triggerTypes?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
        $this->triggerTypes = $values['triggerTypes'] ?? null;
    }
}
