<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * What the contact did with your WhatsApp campaigns, and when.
 */
class WhatsappActivityCondition extends JsonSerializableType
{
    /**
     * @var value-of<WhatsappActivity> $activity
     */
    #[JsonProperty('activity')]
    public string $activity;

    /**
     * @var ?bool $performed `false` = never did it in the timeframe.
     */
    #[JsonProperty('performed')]
    public ?bool $performed;

    /**
     * @var ?Occurrence $occurrence
     */
    #[JsonProperty('occurrence')]
    public ?Occurrence $occurrence;

    /**
     * @var ActivityTimeframe $timeframe
     */
    #[JsonProperty('timeframe')]
    public ActivityTimeframe $timeframe;

    /**
     * @var ?CampaignIdFilter $campaignIds
     */
    #[JsonProperty('campaignIds')]
    public ?CampaignIdFilter $campaignIds;

    /**
     * @param array{
     *   activity: value-of<WhatsappActivity>,
     *   timeframe: ActivityTimeframe,
     *   performed?: ?bool,
     *   occurrence?: ?Occurrence,
     *   campaignIds?: ?CampaignIdFilter,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->activity = $values['activity'];
        $this->performed = $values['performed'] ?? null;
        $this->occurrence = $values['occurrence'] ?? null;
        $this->timeframe = $values['timeframe'];
        $this->campaignIds = $values['campaignIds'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
