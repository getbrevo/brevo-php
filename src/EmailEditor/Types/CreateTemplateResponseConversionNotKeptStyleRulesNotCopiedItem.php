<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

class CreateTemplateResponseConversionNotKeptStyleRulesNotCopiedItem extends JsonSerializableType
{
    /**
     * - `mobile`: an `@media` rule for a screen size or device (`max-width`, `orientation`, ...). Not supported yet: the mobile layout is not kept.
     * - `dark-mode`: an `@media (prefers-color-scheme: dark)` rule, or an Outlook.com dark mode selector (`[data-ogsc]`, `[data-ogsb]`). Not supported yet: the dark mode colours are not kept.
     * - `pseudo-class`: a rule for a state or a part of an element (`:hover`, `:focus`, `::before`, ...). Usually nothing to do.
     * - `font`: an `@font-face` or `@import` rule. Usually nothing to do: the design uses the editor's fonts.
     * - `other-at-rule`: any other `@` rule (`@keyframes`, `@supports`, `@page`, an `@media` for print or every screen).
     *
     * @var value-of<CreateTemplateResponseConversionNotKeptStyleRulesNotCopiedItemReason> $reason
     */
    #[JsonProperty('reason')]
    public string $reason;

    /**
     * @var int $count Number of distinct rules. An at-rule counts once for all the rules inside it; each selector of a list counts on its own.
     */
    #[JsonProperty('count')]
    public int $count;

    /**
     * @var array<string> $examples The first two rules seen, a selector (`.btn:hover`) or an at-rule with its condition (`@media (max-width:600px)`). An example longer than 80 characters is cut and ends with `…`.
     */
    #[JsonProperty('examples'), ArrayType(['string'])]
    public array $examples;

    /**
     * @param array{
     *   reason: value-of<CreateTemplateResponseConversionNotKeptStyleRulesNotCopiedItemReason>,
     *   count: int,
     *   examples: array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->reason = $values['reason'];
        $this->count = $values['count'];
        $this->examples = $values['examples'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
