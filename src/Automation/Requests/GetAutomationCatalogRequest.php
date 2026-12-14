<?php

namespace Brevo\Automation\Requests;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Automation\Types\GetAutomationCatalogRequestCategory;

class GetAutomationCatalogRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<GetAutomationCatalogRequestCategory> $category Optional. Return only the trigger and step types of one category, the editor's sidebar categories in lower case. `crm` is accepted for `deals`. The value is case-sensitive; any other value is refused with 400.
     */
    public ?string $category;

    /**
     * @param array{
     *   category?: ?value-of<GetAutomationCatalogRequestCategory>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->category = $values['category'] ?? null;
    }
}
