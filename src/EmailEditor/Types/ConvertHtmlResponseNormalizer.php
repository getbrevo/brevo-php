<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * What the normalizer did. Left out when `normalize` is `false`.
 */
class ConvertHtmlResponseNormalizer extends JsonSerializableType
{
    /**
     * @var ?bool $applied The HTML was rewritten
     */
    #[JsonProperty('applied')]
    public ?bool $applied;

    /**
     * @var ?array<ConvertHtmlResponseNormalizerChangesItem> $changes Every rewrite, in order
     */
    #[JsonProperty('changes'), ArrayType([ConvertHtmlResponseNormalizerChangesItem::class])]
    public ?array $changes;

    /**
     * @var ?array<ConvertHtmlResponseNormalizerDroppedItem> $dropped Content the normalizer removed while rewriting the HTML, such as an image or a second link inside a button. Only present when `normalize` is `true`. Change that part of the HTML, for example put the image in its own row next to the button, and convert again. What the editor cannot hold at all is in `notKept`.
     */
    #[JsonProperty('dropped'), ArrayType([ConvertHtmlResponseNormalizerDroppedItem::class])]
    public ?array $dropped;

    /**
     * @var ?array<ConvertHtmlResponseNormalizerRemainingItem> $remaining Problems still found after rewriting
     */
    #[JsonProperty('remaining'), ArrayType([ConvertHtmlResponseNormalizerRemainingItem::class])]
    public ?array $remaining;

    /**
     * @var ?string $warning Why the original HTML was used (larger than 128 KiB, or the normalizer failed)
     */
    #[JsonProperty('warning')]
    public ?string $warning;

    /**
     * @param array{
     *   applied?: ?bool,
     *   changes?: ?array<ConvertHtmlResponseNormalizerChangesItem>,
     *   dropped?: ?array<ConvertHtmlResponseNormalizerDroppedItem>,
     *   remaining?: ?array<ConvertHtmlResponseNormalizerRemainingItem>,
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
