<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * How `html` was converted. Only returned when `html` was sent. `normalizer.dropped` and `notKept` explain most of what was left out; `lost` is the safety net that catches anything else.
 */
class UpdateTemplateResponseConversion extends JsonSerializableType
{
    /**
     * @var ?UpdateTemplateResponseConversionNormalizer $normalizer What the normalizer did, as in the HTML conversion. Null when `normalize` was `false`.
     */
    #[JsonProperty('normalizer')]
    public ?UpdateTemplateResponseConversionNormalizer $normalizer;

    /**
     * @var ?UpdateTemplateResponseConversionLost $lost Safety net: what the HTML sent has and the HTML saved does not, found by comparing the two. Fix that part of the HTML and update the template with `html`. A rewritten URL (`www.x.com` saved as `https://www.x.com`) can be a false alarm. Content the editor adds, such as the unsubscribe link, is never listed. Losses explained elsewhere are usually also in `notKept` or `normalizer.dropped`. Each list holds at most 20 items and is empty when nothing was lost.
     */
    #[JsonProperty('lost')]
    public ?UpdateTemplateResponseConversionLost $lost;

    /**
     * @var ?UpdateTemplateResponseConversionNotKept $notKept What the drag-and-drop editor cannot hold, so the design leaves it out on purpose. Always returned, even when `normalize` is `false`. Content the normalizer removed while rewriting is in `normalizer.dropped`; anything missing from the saved template is in `lost`. Each list is empty when there is nothing to report and holds at most 20 items, without duplicates, in the order they appear in the HTML.
     */
    #[JsonProperty('notKept')]
    public ?UpdateTemplateResponseConversionNotKept $notKept;

    /**
     * @param array{
     *   normalizer?: ?UpdateTemplateResponseConversionNormalizer,
     *   lost?: ?UpdateTemplateResponseConversionLost,
     *   notKept?: ?UpdateTemplateResponseConversionNotKept,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->normalizer = $values['normalizer'] ?? null;
        $this->lost = $values['lost'] ?? null;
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
