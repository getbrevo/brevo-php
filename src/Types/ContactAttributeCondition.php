<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * A contact attribute, such as `FIRSTNAME` or `COUNTRY`, and a filter on its value.
 */
class ContactAttributeCondition extends JsonSerializableType
{
    /**
     * @var string $attribute Attribute name
     */
    #[JsonProperty('attribute')]
    public string $attribute;

    /**
     * @var Filter $filter
     */
    #[JsonProperty('filter')]
    public Filter $filter;

    /**
     * @param array{
     *   attribute: string,
     *   filter: Filter,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->attribute = $values['attribute'];
        $this->filter = $values['filter'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
