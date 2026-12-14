<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * What the normalizer did, as in the HTML conversion. Null when `normalize` was `false`.
 */
class UpdateTemplateResponseConversionNormalizer extends JsonSerializableType
{
    /**
     * @var ?bool $applied The HTML was rewritten
     */
    #[JsonProperty('applied')]
    public ?bool $applied;

    /**
     * @var ?array<UpdateTemplateResponseConversionNormalizerChangesItem> $changes Every rewrite, in order
     */
    #[JsonProperty('changes'), ArrayType([UpdateTemplateResponseConversionNormalizerChangesItem::class])]
    public ?array $changes;

    /**
     * @var ?array<UpdateTemplateResponseConversionNormalizerDroppedItem> $dropped Content the normalizer removed while rewriting the HTML, such as an image or a second link inside a button. Only present when `normalize` is `true`. Change that part of the HTML, for example put the image in its own row next to the button, and update the template with `html` again. What the editor cannot hold at all is in `notKept`; anything missing from the saved template is in `lost`.
     */
    #[JsonProperty('dropped'), ArrayType([UpdateTemplateResponseConversionNormalizerDroppedItem::class])]
    public ?array $dropped;

    /**
     * @var ?array<UpdateTemplateResponseConversionNormalizerRemainingItem> $remaining Problems still found after rewriting
     */
    #[JsonProperty('remaining'), ArrayType([UpdateTemplateResponseConversionNormalizerRemainingItem::class])]
    public ?array $remaining;

    /**
     * @var ?string $warning Why the original HTML was used (larger than 128 KiB, or the normalizer failed)
     */
    #[JsonProperty('warning')]
    public ?string $warning;

    /**
     * @param array{
     *   applied?: ?bool,
     *   changes?: ?array<UpdateTemplateResponseConversionNormalizerChangesItem>,
     *   dropped?: ?array<UpdateTemplateResponseConversionNormalizerDroppedItem>,
     *   remaining?: ?array<UpdateTemplateResponseConversionNormalizerRemainingItem>,
     *   warning?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->applied = $values['applied'] ?? null;
        $this->changes = $values['changes'] ?? null;
        $this->dropped = $values['dropped'] ?? null;
        $this->remaining = $values['remaining'] ?? null;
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
