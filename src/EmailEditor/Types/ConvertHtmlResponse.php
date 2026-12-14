<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class ConvertHtmlResponse extends JsonSerializableType
{
    /**
     * @var ?value-of<ConvertHtmlResponseFormat> $format Format of `design`, as requested
     */
    #[JsonProperty('format')]
    public ?string $format;

    /**
     * @var mixed $design The drag-and-drop design. An object when `format` is `json`; a YAML string when `format` is `yaml`.
     */
    #[JsonProperty('design')]
    public mixed $design;

    /**
     * @var ?ConvertHtmlResponseNormalizer $normalizer What the normalizer did. Left out when `normalize` is `false`.
     */
    #[JsonProperty('normalizer')]
    public ?ConvertHtmlResponseNormalizer $normalizer;

    /**
     * @var ?ConvertHtmlResponseNotKept $notKept What the drag-and-drop editor cannot hold, so the design leaves it out on purpose. Always returned, even when `normalize` is `false`. Content the normalizer removed while rewriting is in `normalizer.dropped`; anything missing from a saved template is in `conversion.lost` of the create or update template response. Each list is empty when there is nothing to report and holds at most 20 items, without duplicates, in the order they appear in the HTML.
     */
    #[JsonProperty('notKept')]
    public ?ConvertHtmlResponseNotKept $notKept;

    /**
     * @param array{
     *   format?: ?value-of<ConvertHtmlResponseFormat>,
     *   design?: mixed,
     *   normalizer?: ?ConvertHtmlResponseNormalizer,
     *   notKept?: ?ConvertHtmlResponseNotKept,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->format = $values['format'] ?? null;
        $this->design = $values['design'] ?? null;
        $this->normalizer = $values['normalizer'] ?? null;
        $this->notKept = $values['notKept'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
