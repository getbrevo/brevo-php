<?php

namespace Brevo\Automation\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class ValidateWorkflowRequestTriggersItemListsItem extends JsonSerializableType
{
    /**
     * @var int $id List ID
     */
    #[JsonProperty('id')]
    public int $id;

    /**
     * @var string $name List name. When it differs from the account's name, the account's name is stored and a list_name_replaced warning is returned.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @param array{
     *   id: int,
     *   name: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
