<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Exception;

/**
 * When an activity or event happened. Every type except `inTheNext`.
 */
class ActivityTimeframe extends JsonSerializableType
{
    /**
     * @var (
     *    'allTime'
     *   |'today'
     *   |'yesterday'
     *   |'inTheLast'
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
     *    AllTimeTimeframe
     *   |TodayTimeframe
     *   |YesterdayTimeframe
     *   |InTheLastTimeframe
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
     *    'allTime'
     *   |'today'
     *   |'yesterday'
     *   |'inTheLast'
     *   |'moreThanAgo'
     *   |'onDate'
     *   |'before'
     *   |'after'
     *   |'between'
     *   |'betweenDaysAgo'
     *   |'_unknown'
     * ),
     *   value: (
     *    AllTimeTimeframe
     *   |TodayTimeframe
     *   |YesterdayTimeframe
     *   |InTheLastTimeframe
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
     * @param AllTimeTimeframe $allTime
     * @return ActivityTimeframe
     */
    public static function allTime(AllTimeTimeframe $allTime): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'allTime',
            'value' => $allTime,
        ]);
    }

    /**
     * @param TodayTimeframe $today
     * @return ActivityTimeframe
     */
    public static function today(TodayTimeframe $today): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'today',
            'value' => $today,
        ]);
    }

    /**
     * @param YesterdayTimeframe $yesterday
     * @return ActivityTimeframe
     */
    public static function yesterday(YesterdayTimeframe $yesterday): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'yesterday',
            'value' => $yesterday,
        ]);
    }

    /**
     * @param InTheLastTimeframe $inTheLast
     * @return ActivityTimeframe
     */
    public static function inTheLast(InTheLastTimeframe $inTheLast): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'inTheLast',
            'value' => $inTheLast,
        ]);
    }

    /**
     * @param MoreThanAgoTimeframe $moreThanAgo
     * @return ActivityTimeframe
     */
    public static function moreThanAgo(MoreThanAgoTimeframe $moreThanAgo): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'moreThanAgo',
            'value' => $moreThanAgo,
        ]);
    }

    /**
     * @param OnDateTimeframe $onDate
     * @return ActivityTimeframe
     */
    public static function onDate(OnDateTimeframe $onDate): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'onDate',
            'value' => $onDate,
        ]);
    }

    /**
     * @param BeforeTimeframe $before
     * @return ActivityTimeframe
     */
    public static function before(BeforeTimeframe $before): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'before',
            'value' => $before,
        ]);
    }

    /**
     * @param AfterTimeframe $after
     * @return ActivityTimeframe
     */
    public static function after(AfterTimeframe $after): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'after',
            'value' => $after,
        ]);
    }

    /**
     * @param BetweenTimeframe $between
     * @return ActivityTimeframe
     */
    public static function between(BetweenTimeframe $between): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'between',
            'value' => $between,
        ]);
    }

    /**
     * @param BetweenDaysAgoTimeframe $betweenDaysAgo
     * @return ActivityTimeframe
     */
    public static function betweenDaysAgo(BetweenDaysAgoTimeframe $betweenDaysAgo): ActivityTimeframe
    {
        return new ActivityTimeframe([
            'type' => 'betweenDaysAgo',
            'value' => $betweenDaysAgo,
        ]);
    }

    /**
     * @return bool
     */
    public function isAllTime(): bool
    {
        return $this->value instanceof AllTimeTimeframe && $this->type === 'allTime';
    }

    /**
     * @return AllTimeTimeframe
     */
    public function asAllTime(): AllTimeTimeframe
    {
        if (!($this->value instanceof AllTimeTimeframe && $this->type === 'allTime')) {
            throw new Exception(
                "Expected allTime; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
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
            case 'allTime':
                $value = $this->asAllTime()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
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
            case 'allTime':
                $args['value'] = AllTimeTimeframe::jsonDeserialize($data);
                break;
            case 'today':
                $args['value'] = TodayTimeframe::jsonDeserialize($data);
                break;
            case 'yesterday':
                $args['value'] = YesterdayTimeframe::jsonDeserialize($data);
                break;
            case 'inTheLast':
                $args['value'] = InTheLastTimeframe::jsonDeserialize($data);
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
