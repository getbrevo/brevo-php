<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class UpdateTemplateResponseConversionNormalizerRemainingItem extends JsonSerializableType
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
     * @var ?string $problem
     */
    #[JsonProperty('problem')]
    public ?string $problem;

    /**
     * @param array{
     *   rule?: ?string,
     *   where?: ?string,
     *   problem?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->rule = $values['rule'] ?? null;
        $this->where = $values['where'] ?? null;
        $this->problem = $values['problem'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
