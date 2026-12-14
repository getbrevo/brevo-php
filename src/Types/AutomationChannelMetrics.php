<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Message metrics of a channel or step. A metric the channel does not report is `null`: SMS reports clicks and unsubscribes, WhatsApp unsubscribes, push clicks and unique clicks, and email all of them. Rates are fractions between 0 and 1, `null` when their denominator is 0; open, click-through, unsubscribe and spam complaint rates are over delivered messages, click-to-open over unique opens.
 */
class AutomationChannelMetrics extends JsonSerializableType
{
    /**
     * @var ?int $sent
     */
    #[JsonProperty('sent')]
    public ?int $sent;

    /**
     * @var ?int $delivered
     */
    #[JsonProperty('delivered')]
    public ?int $delivered;

    /**
     * @var ?float $deliverabilityRate
     */
    #[JsonProperty('deliverability_rate')]
    public ?float $deliverabilityRate;

    /**
     * @var ?int $opens
     */
    #[JsonProperty('opens')]
    public ?int $opens;

    /**
     * @var ?int $uniqueOpens
     */
    #[JsonProperty('unique_opens')]
    public ?int $uniqueOpens;

    /**
     * @var ?float $openRate
     */
    #[JsonProperty('open_rate')]
    public ?float $openRate;

    /**
     * @var ?int $clicks
     */
    #[JsonProperty('clicks')]
    public ?int $clicks;

    /**
     * @var ?int $uniqueClicks
     */
    #[JsonProperty('unique_clicks')]
    public ?int $uniqueClicks;

    /**
     * @var ?float $clickThroughRate
     */
    #[JsonProperty('click_through_rate')]
    public ?float $clickThroughRate;

    /**
     * @var ?float $clickToOpenRate
     */
    #[JsonProperty('click_to_open_rate')]
    public ?float $clickToOpenRate;

    /**
     * @var ?int $softBounces
     */
    #[JsonProperty('soft_bounces')]
    public ?int $softBounces;

    /**
     * @var ?int $hardBounces
     */
    #[JsonProperty('hard_bounces')]
    public ?int $hardBounces;

    /**
     * @var ?int $unsubscribes
     */
    #[JsonProperty('unsubscribes')]
    public ?int $unsubscribes;

    /**
     * @var ?float $unsubscribeRate
     */
    #[JsonProperty('unsubscribe_rate')]
    public ?float $unsubscribeRate;

    /**
     * @var ?int $spamComplaints
     */
    #[JsonProperty('spam_complaints')]
    public ?int $spamComplaints;

    /**
     * @var ?float $spamComplaintRate
     */
    #[JsonProperty('spam_complaint_rate')]
    public ?float $spamComplaintRate;

    /**
     * @var ?int $untrackableContacts Contacts whose opens cannot be tracked (email only)
     */
    #[JsonProperty('untrackable_contacts')]
    public ?int $untrackableContacts;

    /**
     * @param array{
     *   sent?: ?int,
     *   delivered?: ?int,
     *   deliverabilityRate?: ?float,
     *   opens?: ?int,
     *   uniqueOpens?: ?int,
     *   openRate?: ?float,
     *   clicks?: ?int,
     *   uniqueClicks?: ?int,
     *   clickThroughRate?: ?float,
     *   clickToOpenRate?: ?float,
     *   softBounces?: ?int,
     *   hardBounces?: ?int,
     *   unsubscribes?: ?int,
     *   unsubscribeRate?: ?float,
     *   spamComplaints?: ?int,
     *   spamComplaintRate?: ?float,
     *   untrackableContacts?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->sent = $values['sent'] ?? null;
        $this->delivered = $values['delivered'] ?? null;
        $this->deliverabilityRate = $values['deliverabilityRate'] ?? null;
        $this->opens = $values['opens'] ?? null;
        $this->uniqueOpens = $values['uniqueOpens'] ?? null;
        $this->openRate = $values['openRate'] ?? null;
        $this->clicks = $values['clicks'] ?? null;
        $this->uniqueClicks = $values['uniqueClicks'] ?? null;
        $this->clickThroughRate = $values['clickThroughRate'] ?? null;
        $this->clickToOpenRate = $values['clickToOpenRate'] ?? null;
        $this->softBounces = $values['softBounces'] ?? null;
        $this->hardBounces = $values['hardBounces'] ?? null;
        $this->unsubscribes = $values['unsubscribes'] ?? null;
        $this->unsubscribeRate = $values['unsubscribeRate'] ?? null;
        $this->spamComplaints = $values['spamComplaints'] ?? null;
        $this->spamComplaintRate = $values['spamComplaintRate'] ?? null;
        $this->untrackableContacts = $values['untrackableContacts'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
