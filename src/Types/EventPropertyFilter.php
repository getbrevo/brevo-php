<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Exception;

/**
 * Must match the property type in the event catalogue: string → text, number → number, bool → boolean, date → date.
 */
class EventPropertyFilter extends JsonSerializableType
{
    /**
     * @var (
     *    'text'
     *   |'number'
     *   |'boolean'
     *   |'date'
     *   |'_unknown'
     * ) $type
     */
    public readonly string $type;

    /**
     * @var (
     *    EventPropertyFilterText
     *   |EventPropertyFilterNumber
     *   |EventPropertyFilterBoolean
     *   |EventPropertyFilterDate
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
     *   |'date'
     *   |'_unknown'
     * ),
     *   value: (
     *    EventPropertyFilterText
     *   |EventPropertyFilterNumber
     *   |EventPropertyFilterBoolean
     *   |EventPropertyFilterDate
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
     * @param EventPropertyFilterText $text
     * @return EventPropertyFilter
     */
    public static function text(EventPropertyFilterText $text): EventPropertyFilter
    {
        return new EventPropertyFilter([
            'type' => 'text',
            'value' => $text,
        ]);
    }

    /**
     * @param EventPropertyFilterNumber $number
     * @return EventPropertyFilter
     */
    public static function number(EventPropertyFilterNumber $number): EventPropertyFilter
    {
        return new EventPropertyFilter([
            'type' => 'number',
            'value' => $number,
        ]);
    }

    /**
     * @param EventPropertyFilterBoolean $boolean
     * @return EventPropertyFilter
     */
    public static function boolean(EventPropertyFilterBoolean $boolean): EventPropertyFilter
    {
        return new EventPropertyFilter([
            'type' => 'boolean',
            'value' => $boolean,
        ]);
    }

    /**
     * @param EventPropertyFilterDate $date
     * @return EventPropertyFilter
     */
    public static function date(EventPropertyFilterDate $date): EventPropertyFilter
    {
        return new EventPropertyFilter([
            'type' => 'date',
            'value' => $date,
        ]);
    }

    /**
     * @return bool
     */
    public function isText(): bool
    {
        return $this->value instanceof EventPropertyFilterText && $this->type === 'text';
    }

    /**
     * @return EventPropertyFilterText
     */
    public function asText(): EventPropertyFilterText
    {
        if (!($this->value instanceof EventPropertyFilterText && $this->type === 'text')) {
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
        return $this->value instanceof EventPropertyFilterNumber && $this->type === 'number';
    }

    /**
     * @return EventPropertyFilterNumber
     */
    public function asNumber(): EventPropertyFilterNumber
    {
        if (!($this->value instanceof EventPropertyFilterNumber && $this->type === 'number')) {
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
        return $this->value instanceof EventPropertyFilterBoolean && $this->type === 'boolean';
    }

    /**
     * @return EventPropertyFilterBoolean
     */
    public function asBoolean(): EventPropertyFilterBoolean
    {
        if (!($this->value instanceof EventPropertyFilterBoolean && $this->type === 'boolean')) {
            throw new Exception(
                "Expected boolean; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isDate(): bool
    {
        return $this->value instanceof EventPropertyFilterDate && $this->type === 'date';
    }

    /**
     * @return EventPropertyFilterDate
     */
    public function asDate(): EventPropertyFilterDate
    {
        if (!($this->value instanceof EventPropertyFilterDate && $this->type === 'date')) {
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
                $args['value'] = EventPropertyFilterText::jsonDeserialize($data);
                break;
            case 'number':
                $args['value'] = EventPropertyFilterNumber::jsonDeserialize($data);
                break;
            case 'boolean':
                $args['value'] = EventPropertyFilterBoolean::jsonDeserialize($data);
                break;
            case 'date':
                $args['value'] = EventPropertyFilterDate::jsonDeserialize($data);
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
