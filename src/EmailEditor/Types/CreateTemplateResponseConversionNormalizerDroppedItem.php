<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class CreateTemplateResponseConversionNormalizerDroppedItem extends JsonSerializableType
{
    /**
     * @var ?string $rule
     */
    #[JsonProperty('rule')]
    public ?string $rule;

    /**
     * @var ?string $where
     */
    #[JsonProperty('where')]
    public ?string $where;

    /**
     * @var ?string $what
     */
    #[JsonProperty('what')]
    public ?string $what;

    /**
     * @param array{
     *   rule?: ?string,
     *   where?: ?string,
     *   what?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->rule = $values['rule'] ?? null;
        $this->where = $values['where'] ?? null;
        $this->what = $values['what'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
