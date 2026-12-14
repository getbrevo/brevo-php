<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class CreateTemplateResponseConversionNormalizerChangesItem extends JsonSerializableType
{
    /**
     * @var ?string $rule
     */
    #[JsonProperty('rule')]
    public ?string $rule;

    /**
     * @var ?string $where Path to the element in the HTML
     */
    #[JsonProperty('where')]
    public ?string $where;

    /**
     * @var ?string $what
     */
    #[JsonProperty('what')]
    public ?string $what;

    /**
     * @var ?bool $dropped Present and true when the rewrite removed content
     */
    #[JsonProperty('dropped')]
    public ?bool $dropped;

    /**
     * @param array{
     *   rule?: ?string,
     *   where?: ?string,
     *   what?: ?string,
     *   dropped?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->rule = $values['rule'] ?? null;
        $this->where = $values['where'] ?? null;
        $this->what = $values['what'] ?? null;
        $this->dropped = $values['dropped'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
