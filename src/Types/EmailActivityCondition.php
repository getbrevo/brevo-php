<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\Union;

/**
 * What the contact did with your email campaigns (received, opened, clicked and more), and when.
 */
class EmailActivityCondition extends JsonSerializableType
{
    /**
     * @var value-of<EmailActivity> $activity
     */
    #[JsonProperty('activity')]
    public string $activity;

    /**
     * @var ?value-of<CampaignType> $campaignType
     */
    #[JsonProperty('campaignType')]
    public ?string $campaignType;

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
     * @var ?TagFilter $tags
     */
    #[JsonProperty('tags')]
    public ?TagFilter $tags;

    /**
     * @var (
     *    TextValueFilter
     *   |TextPresenceFilter
     * )|null $linkUrl Only with activity `clicked`.
     */
    #[JsonProperty('linkUrl'), Union(TextValueFilter::class, TextPresenceFilter::class, 'null')]
    public TextValueFilter|TextPresenceFilter|null $linkUrl;

    /**
     * @var ?bool $includeAppleMpp Only with activity `opened`. Defaults to the account's Apple MPP setting.
     */
    #[JsonProperty('includeAppleMpp')]
    public ?bool $includeAppleMpp;

    /**
     * @param array{
     *   activity: value-of<EmailActivity>,
     *   timeframe: ActivityTimeframe,
     *   campaignType?: ?value-of<CampaignType>,
     *   performed?: ?bool,
     *   occurrence?: ?Occurrence,
     *   campaignIds?: ?CampaignIdFilter,
     *   tags?: ?TagFilter,
     *   linkUrl?: (
     *    TextValueFilter
     *   |TextPresenceFilter
     * )|null,
     *   includeAppleMpp?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->activity = $values['activity'];
        $this->campaignType = $values['campaignType'] ?? null;
        $this->performed = $values['performed'] ?? null;
        $this->occurrence = $values['occurrence'] ?? null;
        $this->timeframe = $values['timeframe'];
        $this->campaignIds = $values['campaignIds'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->linkUrl = $values['linkUrl'] ?? null;
        $this->includeAppleMpp = $values['includeAppleMpp'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
