<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class AutomationWorkflowDefinitionStepsItem extends JsonSerializableType
{
    /**
     * @var int $id Step id assigned by Brevo
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var string $type Step type. Besides the types `POST /automation/workflows` accepts, the read view returns the types set in the Brevo editor: wait_until_event, conditional_split, smart_split, send_whatsapp, send_push, notify_by_email, send_one_to_one_email, assign_user, update_company_attribute, create_task, create_deal, duplicate_deal, update_deal_attribute, and `other` for any other type. More types may be added.
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var ?int $next Id of the step that runs after this one; null at the end of a path, and for a step that branches
     */
    #[JsonProperty('next')]
    public ?int $next;

    /**
     * @param array{
     *   id: int,
     *   type: string,
     *   next?: ?int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->type = $values['type'];
        $this->next = $values['next'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
