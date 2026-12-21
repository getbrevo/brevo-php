<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Exception;

/**
 * How to compare the value. Its `type` must match the type of the attribute it is applied to.
 *
 * | `type` | For attributes of type |
 * |---|---|
 * | `text` | Text |
 * | `number` | Number |
 * | `boolean` | Boolean (yes or no) |
 * | `category` | Category with a single choice, compared by option id |
 * | `multipleCategory` | Category with several choices, compared by option id |
 * | `date` | Date, with a timeframe |
 */
class Filter extends JsonSerializableType
{
    /**
     * @var (
     *    'text'
     *   |'number'
     *   |'boolean'
     *   |'category'
     *   |'multipleCategory'
     *   |'date'
     *   |'_unknown'
     * ) $type
     */
    public readonly string $type;

    /**
     * @var (
     *    FilterText
     *   |FilterNumber
     *   |FilterBoolean
     *   |FilterCategory
     *   |FilterMultipleCategory
     *   |FilterDate
     *   |mixed
     * ) $value
     */
    public readonly mixed $value;

    /**
     * @param array{
     *   type: (
     *    'text'
     *   |'number'
     *   |'boolean'
     *   |'category'
     *   |'multipleCategory'
     *   |'date'
     *   |'_unknown'
     * ),
     *   value: (
     *    FilterText
     *   |FilterNumber
     *   |FilterBoolean
     *   |FilterCategory
     *   |FilterMultipleCategory
     *   |FilterDate
     *   |mixed
     * ),
     * } $values
     */
    private function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->value = $values['value'];
    }

    /**
     * @param FilterText $text
     * @return Filter
     */
    public static function text(FilterText $text): Filter
    {
        return new Filter([
            'type' => 'text',
            'value' => $text,
        ]);
    }

    /**
     * @param FilterNumber $number
     * @return Filter
     */
    public static function number(FilterNumber $number): Filter
    {
        return new Filter([
            'type' => 'number',
            'value' => $number,
        ]);
    }

    /**
     * @param FilterBoolean $boolean
     * @return Filter
     */
    public static function boolean(FilterBoolean $boolean): Filter
    {
        return new Filter([
            'type' => 'boolean',
            'value' => $boolean,
        ]);
    }

    /**
     * @param FilterCategory $category
     * @return Filter
     */
    public static function category(FilterCategory $category): Filter
    {
        return new Filter([
            'type' => 'category',
            'value' => $category,
        ]);
    }

    /**
     * @param FilterMultipleCategory $multipleCategory
     * @return Filter
     */
    public static function multipleCategory(FilterMultipleCategory $multipleCategory): Filter
    {
        return new Filter([
            'type' => 'multipleCategory',
            'value' => $multipleCategory,
        ]);
    }

    /**
     * @param FilterDate $date
     * @return Filter
     */
    public static function date(FilterDate $date): Filter
    {
        return new Filter([
            'type' => 'date',
            'value' => $date,
        ]);
    }

    /**
     * @return bool
     */
    public function isText(): bool
    {
        return $this->value instanceof FilterText && $this->type === 'text';
    }

    /**
     * @return FilterText
     */
    public function asText(): FilterText
    {
        if (!($this->value instanceof FilterText && $this->type === 'text')) {
            throw new Exception(
                "Expected text; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isNumber(): bool
    {
        return $this->value instanceof FilterNumber && $this->type === 'number';
    }

    /**
     * @return FilterNumber
     */
    public function asNumber(): FilterNumber
    {
        if (!($this->value instanceof FilterNumber && $this->type === 'number')) {
            throw new Exception(
                "Expected number; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isBoolean(): bool
    {
        return $this->value instanceof FilterBoolean && $this->type === 'boolean';
    }

    /**
     * @return FilterBoolean
     */
    public function asBoolean(): FilterBoolean
    {
        if (!($this->value instanceof FilterBoolean && $this->type === 'boolean')) {
            throw new Exception(
                "Expected boolean; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isCategory(): bool
    {
        return $this->value instanceof FilterCategory && $this->type === 'category';
    }

    /**
     * @return FilterCategory
     */
    public function asCategory(): FilterCategory
    {
        if (!($this->value instanceof FilterCategory && $this->type === 'category')) {
            throw new Exception(
                "Expected category; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isMultipleCategory(): bool
    {
        return $this->value instanceof FilterMultipleCategory && $this->type === 'multipleCategory';
    }

    /**
     * @return FilterMultipleCategory
     */
    public function asMultipleCategory(): FilterMultipleCategory
    {
        if (!($this->value instanceof FilterMultipleCategory && $this->type === 'multipleCategory')) {
            throw new Exception(
                "Expected multipleCategory; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isDate(): bool
    {
        return $this->value instanceof FilterDate && $this->type === 'date';
    }

    /**
     * @return FilterDate
     */
    public function asDate(): FilterDate
    {
        if (!($this->value instanceof FilterDate && $this->type === 'date')) {
            throw new Exception(
                "Expected date; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }

    /**
     * @return array<mixed>
     */
    public function jsonSerialize(): array
    {
        $result = [];
        $result['type'] = $this->type;

        $base = parent::jsonSerialize();
        $result = array_merge($base, $result);

        switch ($this->type) {
            case 'text':
                $value = $this->asText()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'number':
                $value = $this->asNumber()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'boolean':
                $value = $this->asBoolean()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'category':
                $value = $this->asCategory()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'multipleCategory':
                $value = $this->asMultipleCategory()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'date':
                $value = $this->asDate()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case '_unknown':
            default:
                if (is_null($this->value)) {
                    break;
                }
                if ($this->value instanceof JsonSerializableType) {
                    $value = $this->value->jsonSerialize();
                    $result = array_merge($value, $result);
                } elseif (is_array($this->value)) {
                    $result = array_merge($this->value, $result);
                }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function jsonDeserialize(array $data): static
    {
        $args = [];
        if (!array_key_exists('type', $data)) {
            throw new Exception(
                "JSON data is missing property 'type'",
            );
        }
        $type = $data['type'];
        if (!(is_string($type))) {
            throw new Exception(
                "Expected property 'type' in JSON data to be string, instead received " . get_debug_type($data['type']),
            );
        }

        $args['type'] = $type;
        switch ($type) {
            case 'text':
                $args['value'] = FilterText::jsonDeserialize($data);
                break;
            case 'number':
                $args['value'] = FilterNumber::jsonDeserialize($data);
                break;
            case 'boolean':
                $args['value'] = FilterBoolean::jsonDeserialize($data);
                break;
            case 'category':
                $args['value'] = FilterCategory::jsonDeserialize($data);
                break;
            case 'multipleCategory':
                $args['value'] = FilterMultipleCategory::jsonDeserialize($data);
                break;
            case 'date':
                $args['value'] = FilterDate::jsonDeserialize($data);
                break;
            case '_unknown':
            default:
                $args['type'] = '_unknown';
                $args['value'] = $data;
        }

        // @phpstan-ignore-next-line
        return new static($args);
    }
}
