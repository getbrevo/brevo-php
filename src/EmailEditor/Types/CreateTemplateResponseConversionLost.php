<?php

namespace Brevo\EmailEditor\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;

/**
 * Safety net: what the HTML sent has and the HTML saved does not, found by comparing the two. Fix that part of the HTML and update the template with `html`. A rewritten URL (`www.x.com` saved as `https://www.x.com`) can be a false alarm. Content the editor adds, such as the unsubscribe link, is never listed. Losses explained elsewhere are usually also in `notKept` or `normalizer.dropped`. Each list holds at most 20 items and is empty when nothing was lost.
 */
class CreateTemplateResponseConversionLost extends JsonSerializableType
{
    /**
     * @var ?array<string> $texts Visible text, with whitespace collapsed. Text of one character or only punctuation is not checked.
     */
    #[JsonProperty('texts'), ArrayType(['string'])]
    public ?array $texts;

    /**
     * @var ?array<string> $links Link addresses (`href`)
     */
    #[JsonProperty('links'), ArrayType(['string'])]
    public ?array $links;

    /**
     * @var ?array<string> $images Image addresses (`src`)
     */
    #[JsonProperty('images'), ArrayType(['string'])]
    public ?array $images;

    /**
     * @var ?array<string> $tags Template tags such as `{{ params.NAME }}` or `{% if ... %}`, with inner whitespace collapsed
     */
    #[JsonProperty('tags'), ArrayType(['string'])]
    public ?array $tags;

    /**
     * @param array{
     *   texts?: ?array<string>,
     *   links?: ?array<string>,
     *   images?: ?array<string>,
     *   tags?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->texts = $values['texts'] ?? null;
        $this->links = $values['links'] ?? null;
        $this->images = $values['images'] ?? null;
        $this->tags = $values['tags'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
