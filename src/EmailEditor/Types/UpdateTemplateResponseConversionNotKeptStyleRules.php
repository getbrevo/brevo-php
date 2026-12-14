<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * `<style>` rules that could not be copied onto the elements, when the reader can notice it. The converter reads only `style` attributes, so the rules of a `<style>` block are first copied onto the elements they match. Rules whose loss is not visible are never listed: resets (`*`), `:link`, `:visited` and `:root` rules, email client workarounds, and rules that style no element.
 */
class UpdateTemplateResponseConversionNotKeptStyleRules extends JsonSerializableType
{
    /**
     * @var array<UpdateTemplateResponseConversionNotKeptStyleRulesNotCopiedItem> $notCopied One group per reason, in the order of `reason`. A reason with no rule is left out.
     */
    #[JsonProperty('notCopied'), ArrayType([UpdateTemplateResponseConversionNotKeptStyleRulesNotCopiedItem::class])]
    public array $notCopied;

    /**
     * @var ?string $warning Why no rule at all was copied, a fixed sentence; absent when rules were copied. "A <style> block has an unclosed brace, so its rules were not copied onto the elements." (`notCopied` is then empty): close the brace and send the HTML again. The other values say the HTML is larger than 128 KiB, or that the rules could not be copied.
     */
    #[JsonProperty('warning')]
    public ?string $warning;

    /**
     * @param array{
     *   notCopied: array<UpdateTemplateResponseConversionNotKeptStyleRulesNotCopiedItem>,
     *   warning?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->notCopied = $values['notCopied'];
        $this->warning = $values['warning'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
