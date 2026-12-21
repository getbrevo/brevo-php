<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Exception;

/**
 * One rule a contact must match. The `type` decides the other fields.
 */
class Condition extends JsonSerializableType
{
    /**
     * @var (
     *    'contactAttribute'
     *   |'contactProperty'
     *   |'listMembership'
     *   |'consentGroupMembership'
     *   |'subscriptionStatus'
     *   |'emailActivity'
     *   |'smsActivity'
     *   |'whatsappActivity'
     *   |'event'
     *   |'_unknown'
     * ) $type
     */
    public readonly string $type;

    /**
     * @var (
     *    ContactAttributeCondition
     *   |ConditionContactProperty
     *   |ConditionListMembership
     *   |ConditionConsentGroupMembership
     *   |SubscriptionStatusCondition
     *   |EmailActivityCondition
     *   |SmsActivityCondition
     *   |WhatsappActivityCondition
     *   |EventCondition
     *   |mixed
     * ) $value
     */
    public readonly mixed $value;

    /**
     * @param array{
     *   type: (
     *    'contactAttribute'
     *   |'contactProperty'
     *   |'listMembership'
     *   |'consentGroupMembership'
     *   |'subscriptionStatus'
     *   |'emailActivity'
     *   |'smsActivity'
     *   |'whatsappActivity'
     *   |'event'
     *   |'_unknown'
     * ),
     *   value: (
     *    ContactAttributeCondition
     *   |ConditionContactProperty
     *   |ConditionListMembership
     *   |ConditionConsentGroupMembership
     *   |SubscriptionStatusCondition
     *   |EmailActivityCondition
     *   |SmsActivityCondition
     *   |WhatsappActivityCondition
     *   |EventCondition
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
     * @param ContactAttributeCondition $contactAttribute
     * @return Condition
     */
    public static function contactAttribute(ContactAttributeCondition $contactAttribute): Condition
    {
        return new Condition([
            'type' => 'contactAttribute',
            'value' => $contactAttribute,
        ]);
    }

    /**
     * @param ConditionContactProperty $contactProperty
     * @return Condition
     */
    public static function contactProperty(ConditionContactProperty $contactProperty): Condition
    {
        return new Condition([
            'type' => 'contactProperty',
            'value' => $contactProperty,
        ]);
    }

    /**
     * @param ConditionListMembership $listMembership
     * @return Condition
     */
    public static function listMembership(ConditionListMembership $listMembership): Condition
    {
        return new Condition([
            'type' => 'listMembership',
            'value' => $listMembership,
        ]);
    }

    /**
     * @param ConditionConsentGroupMembership $consentGroupMembership
     * @return Condition
     */
    public static function consentGroupMembership(ConditionConsentGroupMembership $consentGroupMembership): Condition
    {
        return new Condition([
            'type' => 'consentGroupMembership',
            'value' => $consentGroupMembership,
        ]);
    }

    /**
     * @param SubscriptionStatusCondition $subscriptionStatus
     * @return Condition
     */
    public static function subscriptionStatus(SubscriptionStatusCondition $subscriptionStatus): Condition
    {
        return new Condition([
            'type' => 'subscriptionStatus',
            'value' => $subscriptionStatus,
        ]);
    }

    /**
     * @param EmailActivityCondition $emailActivity
     * @return Condition
     */
    public static function emailActivity(EmailActivityCondition $emailActivity): Condition
    {
        return new Condition([
            'type' => 'emailActivity',
            'value' => $emailActivity,
        ]);
    }

    /**
     * @param SmsActivityCondition $smsActivity
     * @return Condition
     */
    public static function smsActivity(SmsActivityCondition $smsActivity): Condition
    {
        return new Condition([
            'type' => 'smsActivity',
            'value' => $smsActivity,
        ]);
    }

    /**
     * @param WhatsappActivityCondition $whatsappActivity
     * @return Condition
     */
    public static function whatsappActivity(WhatsappActivityCondition $whatsappActivity): Condition
    {
        return new Condition([
            'type' => 'whatsappActivity',
            'value' => $whatsappActivity,
        ]);
    }

    /**
     * @param EventCondition $event
     * @return Condition
     */
    public static function event(EventCondition $event): Condition
    {
        return new Condition([
            'type' => 'event',
            'value' => $event,
        ]);
    }

    /**
     * @return bool
     */
    public function isContactAttribute(): bool
    {
        return $this->value instanceof ContactAttributeCondition && $this->type === 'contactAttribute';
    }

    /**
     * @return ContactAttributeCondition
     */
    public function asContactAttribute(): ContactAttributeCondition
    {
        if (!($this->value instanceof ContactAttributeCondition && $this->type === 'contactAttribute')) {
            throw new Exception(
                "Expected contactAttribute; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isContactProperty(): bool
    {
        return $this->value instanceof ConditionContactProperty && $this->type === 'contactProperty';
    }

    /**
     * @return ConditionContactProperty
     */
    public function asContactProperty(): ConditionContactProperty
    {
        if (!($this->value instanceof ConditionContactProperty && $this->type === 'contactProperty')) {
            throw new Exception(
                "Expected contactProperty; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isListMembership(): bool
    {
        return $this->value instanceof ConditionListMembership && $this->type === 'listMembership';
    }

    /**
     * @return ConditionListMembership
     */
    public function asListMembership(): ConditionListMembership
    {
        if (!($this->value instanceof ConditionListMembership && $this->type === 'listMembership')) {
            throw new Exception(
                "Expected listMembership; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isConsentGroupMembership(): bool
    {
        return $this->value instanceof ConditionConsentGroupMembership && $this->type === 'consentGroupMembership';
    }

    /**
     * @return ConditionConsentGroupMembership
     */
    public function asConsentGroupMembership(): ConditionConsentGroupMembership
    {
        if (!($this->value instanceof ConditionConsentGroupMembership && $this->type === 'consentGroupMembership')) {
            throw new Exception(
                "Expected consentGroupMembership; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isSubscriptionStatus(): bool
    {
        return $this->value instanceof SubscriptionStatusCondition && $this->type === 'subscriptionStatus';
    }

    /**
     * @return SubscriptionStatusCondition
     */
    public function asSubscriptionStatus(): SubscriptionStatusCondition
    {
        if (!($this->value instanceof SubscriptionStatusCondition && $this->type === 'subscriptionStatus')) {
            throw new Exception(
                "Expected subscriptionStatus; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isEmailActivity(): bool
    {
        return $this->value instanceof EmailActivityCondition && $this->type === 'emailActivity';
    }

    /**
     * @return EmailActivityCondition
     */
    public function asEmailActivity(): EmailActivityCondition
    {
        if (!($this->value instanceof EmailActivityCondition && $this->type === 'emailActivity')) {
            throw new Exception(
                "Expected emailActivity; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isSmsActivity(): bool
    {
        return $this->value instanceof SmsActivityCondition && $this->type === 'smsActivity';
    }

    /**
     * @return SmsActivityCondition
     */
    public function asSmsActivity(): SmsActivityCondition
    {
        if (!($this->value instanceof SmsActivityCondition && $this->type === 'smsActivity')) {
            throw new Exception(
                "Expected smsActivity; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isWhatsappActivity(): bool
    {
        return $this->value instanceof WhatsappActivityCondition && $this->type === 'whatsappActivity';
    }

    /**
     * @return WhatsappActivityCondition
     */
    public function asWhatsappActivity(): WhatsappActivityCondition
    {
        if (!($this->value instanceof WhatsappActivityCondition && $this->type === 'whatsappActivity')) {
            throw new Exception(
                "Expected whatsappActivity; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isEvent(): bool
    {
        return $this->value instanceof EventCondition && $this->type === 'event';
    }

    /**
     * @return EventCondition
     */
    public function asEvent(): EventCondition
    {
        if (!($this->value instanceof EventCondition && $this->type === 'event')) {
            throw new Exception(
                "Expected event; got " . $this->type . " with value of type " . get_debug_type($this->value),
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
            case 'contactAttribute':
                $value = $this->asContactAttribute()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'contactProperty':
                $value = $this->asContactProperty()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'listMembership':
                $value = $this->asListMembership()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'consentGroupMembership':
                $value = $this->asConsentGroupMembership()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'subscriptionStatus':
                $value = $this->asSubscriptionStatus()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'emailActivity':
                $value = $this->asEmailActivity()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'smsActivity':
                $value = $this->asSmsActivity()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'whatsappActivity':
                $value = $this->asWhatsappActivity()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'event':
                $value = $this->asEvent()->jsonSerialize();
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
            case 'contactAttribute':
                $args['value'] = ContactAttributeCondition::jsonDeserialize($data);
                break;
            case 'contactProperty':
                $args['value'] = ConditionContactProperty::jsonDeserialize($data);
                break;
            case 'listMembership':
                $args['value'] = ConditionListMembership::jsonDeserialize($data);
                break;
            case 'consentGroupMembership':
                $args['value'] = ConditionConsentGroupMembership::jsonDeserialize($data);
                break;
            case 'subscriptionStatus':
                $args['value'] = SubscriptionStatusCondition::jsonDeserialize($data);
                break;
            case 'emailActivity':
                $args['value'] = EmailActivityCondition::jsonDeserialize($data);
                break;
            case 'smsActivity':
                $args['value'] = SmsActivityCondition::jsonDeserialize($data);
                break;
            case 'whatsappActivity':
                $args['value'] = WhatsappActivityCondition::jsonDeserialize($data);
                break;
            case 'event':
                $args['value'] = EventCondition::jsonDeserialize($data);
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
