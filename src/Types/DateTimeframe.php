<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Exception;

/**
 * Window for a date attribute or property. Every type except `allTime`.
 */
class DateTimeframe extends JsonSerializableType
{
    /**
     * @var (
     *    'today'
     *   |'yesterday'
     *   |'inTheLast'
     *   |'inTheNext'
     *   |'moreThanAgo'
     *   |'onDate'
     *   |'before'
     *   |'after'
     *   |'between'
     *   |'betweenDaysAgo'
     *   |'_unknown'
     * ) $type
     */
    public readonly string $type;

    /**
     * @var (
     *    TodayTimeframe
     *   |YesterdayTimeframe
     *   |InTheLastTimeframe
     *   |InTheNextTimeframe
     *   |MoreThanAgoTimeframe
     *   |OnDateTimeframe
     *   |BeforeTimeframe
     *   |AfterTimeframe
     *   |BetweenTimeframe
     *   |BetweenDaysAgoTimeframe
     *   |mixed
     * ) $value
     */
    public readonly mixed $value;

    /**
     * @param array{
     *   type: (
     *    'today'
     *   |'yesterday'
     *   |'inTheLast'
     *   |'inTheNext'
     *   |'moreThanAgo'
     *   |'onDate'
     *   |'before'
     *   |'after'
     *   |'between'
     *   |'betweenDaysAgo'
     *   |'_unknown'
     * ),
     *   value: (
     *    TodayTimeframe
     *   |YesterdayTimeframe
     *   |InTheLastTimeframe
     *   |InTheNextTimeframe
     *   |MoreThanAgoTimeframe
     *   |OnDateTimeframe
     *   |BeforeTimeframe
     *   |AfterTimeframe
     *   |BetweenTimeframe
     *   |BetweenDaysAgoTimeframe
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
     * @param TodayTimeframe $today
     * @return DateTimeframe
     */
    public static function today(TodayTimeframe $today): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'today',
            'value' => $today,
        ]);
    }

    /**
     * @param YesterdayTimeframe $yesterday
     * @return DateTimeframe
     */
    public static function yesterday(YesterdayTimeframe $yesterday): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'yesterday',
            'value' => $yesterday,
        ]);
    }

    /**
     * @param InTheLastTimeframe $inTheLast
     * @return DateTimeframe
     */
    public static function inTheLast(InTheLastTimeframe $inTheLast): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'inTheLast',
            'value' => $inTheLast,
        ]);
    }

    /**
     * @param InTheNextTimeframe $inTheNext
     * @return DateTimeframe
     */
    public static function inTheNext(InTheNextTimeframe $inTheNext): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'inTheNext',
            'value' => $inTheNext,
        ]);
    }

    /**
     * @param MoreThanAgoTimeframe $moreThanAgo
     * @return DateTimeframe
     */
    public static function moreThanAgo(MoreThanAgoTimeframe $moreThanAgo): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'moreThanAgo',
            'value' => $moreThanAgo,
        ]);
    }

    /**
     * @param OnDateTimeframe $onDate
     * @return DateTimeframe
     */
    public static function onDate(OnDateTimeframe $onDate): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'onDate',
            'value' => $onDate,
        ]);
    }

    /**
     * @param BeforeTimeframe $before
     * @return DateTimeframe
     */
    public static function before(BeforeTimeframe $before): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'before',
            'value' => $before,
        ]);
    }

    /**
     * @param AfterTimeframe $after
     * @return DateTimeframe
     */
    public static function after(AfterTimeframe $after): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'after',
            'value' => $after,
        ]);
    }

    /**
     * @param BetweenTimeframe $between
     * @return DateTimeframe
     */
    public static function between(BetweenTimeframe $between): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'between',
            'value' => $between,
        ]);
    }

    /**
     * @param BetweenDaysAgoTimeframe $betweenDaysAgo
     * @return DateTimeframe
     */
    public static function betweenDaysAgo(BetweenDaysAgoTimeframe $betweenDaysAgo): DateTimeframe
    {
        return new DateTimeframe([
            'type' => 'betweenDaysAgo',
            'value' => $betweenDaysAgo,
        ]);
    }

    /**
     * @return bool
     */
    public function isToday(): bool
    {
        return $this->value instanceof TodayTimeframe && $this->type === 'today';
    }

    /**
     * @return TodayTimeframe
     */
    public function asToday(): TodayTimeframe
    {
        if (!($this->value instanceof TodayTimeframe && $this->type === 'today')) {
            throw new Exception(
                "Expected today; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isYesterday(): bool
    {
        return $this->value instanceof YesterdayTimeframe && $this->type === 'yesterday';
    }

    /**
     * @return YesterdayTimeframe
     */
    public function asYesterday(): YesterdayTimeframe
    {
        if (!($this->value instanceof YesterdayTimeframe && $this->type === 'yesterday')) {
            throw new Exception(
                "Expected yesterday; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isInTheLast(): bool
    {
        return $this->value instanceof InTheLastTimeframe && $this->type === 'inTheLast';
    }

    /**
     * @return InTheLastTimeframe
     */
    public function asInTheLast(): InTheLastTimeframe
    {
        if (!($this->value instanceof InTheLastTimeframe && $this->type === 'inTheLast')) {
            throw new Exception(
                "Expected inTheLast; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isInTheNext(): bool
    {
        return $this->value instanceof InTheNextTimeframe && $this->type === 'inTheNext';
    }

    /**
     * @return InTheNextTimeframe
     */
    public function asInTheNext(): InTheNextTimeframe
    {
        if (!($this->value instanceof InTheNextTimeframe && $this->type === 'inTheNext')) {
            throw new Exception(
                "Expected inTheNext; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isMoreThanAgo(): bool
    {
        return $this->value instanceof MoreThanAgoTimeframe && $this->type === 'moreThanAgo';
    }

    /**
     * @return MoreThanAgoTimeframe
     */
    public function asMoreThanAgo(): MoreThanAgoTimeframe
    {
        if (!($this->value instanceof MoreThanAgoTimeframe && $this->type === 'moreThanAgo')) {
            throw new Exception(
                "Expected moreThanAgo; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isOnDate(): bool
    {
        return $this->value instanceof OnDateTimeframe && $this->type === 'onDate';
    }

    /**
     * @return OnDateTimeframe
     */
    public function asOnDate(): OnDateTimeframe
    {
        if (!($this->value instanceof OnDateTimeframe && $this->type === 'onDate')) {
            throw new Exception(
                "Expected onDate; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isBefore(): bool
    {
        return $this->value instanceof BeforeTimeframe && $this->type === 'before';
    }

    /**
     * @return BeforeTimeframe
     */
    public function asBefore(): BeforeTimeframe
    {
        if (!($this->value instanceof BeforeTimeframe && $this->type === 'before')) {
            throw new Exception(
                "Expected before; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isAfter(): bool
    {
        return $this->value instanceof AfterTimeframe && $this->type === 'after';
    }

    /**
     * @return AfterTimeframe
     */
    public function asAfter(): AfterTimeframe
    {
        if (!($this->value instanceof AfterTimeframe && $this->type === 'after')) {
            throw new Exception(
                "Expected after; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isBetween(): bool
    {
        return $this->value instanceof BetweenTimeframe && $this->type === 'between';
    }

    /**
     * @return BetweenTimeframe
     */
    public function asBetween(): BetweenTimeframe
    {
        if (!($this->value instanceof BetweenTimeframe && $this->type === 'between')) {
            throw new Exception(
                "Expected between; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isBetweenDaysAgo(): bool
    {
        return $this->value instanceof BetweenDaysAgoTimeframe && $this->type === 'betweenDaysAgo';
    }

    /**
     * @return BetweenDaysAgoTimeframe
     */
    public function asBetweenDaysAgo(): BetweenDaysAgoTimeframe
    {
        if (!($this->value instanceof BetweenDaysAgoTimeframe && $this->type === 'betweenDaysAgo')) {
            throw new Exception(
                "Expected betweenDaysAgo; got " . $this->type . " with value of type " . get_debug_type($this->value),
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
            case 'today':
                $value = $this->asToday()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'yesterday':
                $value = $this->asYesterday()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'inTheLast':
                $value = $this->asInTheLast()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'inTheNext':
                $value = $this->asInTheNext()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'moreThanAgo':
                $value = $this->asMoreThanAgo()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'onDate':
                $value = $this->asOnDate()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'before':
                $value = $this->asBefore()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'after':
                $value = $this->asAfter()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'between':
                $value = $this->asBetween()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'betweenDaysAgo':
                $value = $this->asBetweenDaysAgo()->jsonSerialize();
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
            case 'today':
                $args['value'] = TodayTimeframe::jsonDeserialize($data);
                break;
            case 'yesterday':
                $args['value'] = YesterdayTimeframe::jsonDeserialize($data);
                break;
            case 'inTheLast':
                $args['value'] = InTheLastTimeframe::jsonDeserialize($data);
                break;
            case 'inTheNext':
                $args['value'] = InTheNextTimeframe::jsonDeserialize($data);
                break;
            case 'moreThanAgo':
                $args['value'] = MoreThanAgoTimeframe::jsonDeserialize($data);
                break;
            case 'onDate':
                $args['value'] = OnDateTimeframe::jsonDeserialize($data);
                break;
            case 'before':
                $args['value'] = BeforeTimeframe::jsonDeserialize($data);
                break;
            case 'after':
                $args['value'] = AfterTimeframe::jsonDeserialize($data);
                break;
            case 'between':
                $args['value'] = BetweenTimeframe::jsonDeserialize($data);
                break;
            case 'betweenDaysAgo':
                $args['value'] = BetweenDaysAgoTimeframe::jsonDeserialize($data);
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
