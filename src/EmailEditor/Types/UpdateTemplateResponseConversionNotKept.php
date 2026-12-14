<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * What the drag-and-drop editor cannot hold, so the design leaves it out on purpose. Always returned, even when `normalize` is `false`. Content the normalizer removed while rewriting is in `normalizer.dropped`; anything missing from the saved template is in `lost`. Each list is empty when there is nothing to report and holds at most 20 items, without duplicates, in the order they appear in the HTML.
 */
class UpdateTemplateResponseConversionNotKept extends JsonSerializableType
{
    /**
     * @var UpdateTemplateResponseConversionNotKeptStyleRules $styleRules `<style>` rules that could not be copied onto the elements, when the reader can notice it. The converter reads only `style` attributes, so the rules of a `<style>` block are first copied onto the elements they match. Rules whose loss is not visible are never listed: resets (`*`), `:link`, `:visited` and `:root` rules, email client workarounds, and rules that style no element.
     */
    #[JsonProperty('styleRules')]
    public UpdateTemplateResponseConversionNotKeptStyleRules $styleRules;

    /**
     * @var array<string> $hidden Hidden text, usually the inbox preview line (preheader); the converter removes elements hidden with `display:none`. Set it as the template's `previewText` instead. Whitespace is collapsed and template tags are kept as written. Elements without text, such as a tracking pixel, are not listed.
     */
    #[JsonProperty('hidden'), ArrayType(['string'])]
    public array $hidden;

    /**
     * @var array<string> $outlookOnly Content shown only in Outlook, in conditional comments such as `<!--[if mso]>...<![endif]-->`; the converter removes every comment. If it matters, move it into the normal HTML and send it again. Content shown to other clients (`<!--[if !mso]><!-->...<!--<![endif]-->`) is kept. Blocks that hold only layout or repeat kept content (the VML copy of a button) are not listed; a block with images but no text is listed as `Outlook-only image: <src>`.
     */
    #[JsonProperty('outlookOnly'), ArrayType(['string'])]
    public array $outlookOnly;

    /**
     * @param array{
     *   styleRules: UpdateTemplateResponseConversionNotKeptStyleRules,
     *   hidden: array<string>,
     *   outlookOnly: array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->styleRules = $values['styleRules'];
        $this->hidden = $values['hidden'];
        $this->outlookOnly = $values['outlookOnly'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
