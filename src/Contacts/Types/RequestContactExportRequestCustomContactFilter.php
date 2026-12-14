<?php

namespace Brevo\Contacts\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use DateTime;
use Brevo\Core\Types\Date;

/**
 * Set the filter for the contacts to be exported.
 */
class RequestContactExportRequestCustomContactFilter extends JsonSerializableType
{
    /**
     * **Mandatory if neither actionForEmailCampaigns nor actionForSmsCampaigns is passed.** This will export the contacts on the basis of the provided action, restricted to the contacts selected by the other filters below. * **allContacts** - Fetch all the selected contacts. * **subscribed & unsubscribed** - Fetch the subscribed / unsubscribed (blacklisted via any means) contacts among the selected contacts. * **unsubscribedPerList** - Fetch the contacts that are unsubscribed from the given listId only; this action requires listId.
     *
     * The selection must be narrowed by at least one of **listId**, **segmentId**, **modifiedSince** or **createdSince**. Any of them can be combined with the action, so for example `unsubscribed` together with `modifiedSince` exports the contacts that are currently blocklisted and were modified after the given date-time, with no list or segment involved.
     *
     * @var ?value-of<RequestContactExportRequestCustomContactFilterActionForContacts> $actionForContacts
     */
    #[JsonProperty('actionForContacts')]
    public ?string $actionForContacts;

    /**
     * @var ?value-of<RequestContactExportRequestCustomContactFilterActionForEmailCampaigns> $actionForEmailCampaigns **Mandatory if neither actionForContacts nor actionForSmsCampaigns is passed.** This will export the contacts on the basis of provided action applied on email campaigns. * **openers & nonOpeners** - emailCampaignId is mandatory. Fetch the list of readers / non-readers for a particular email campaign. * **clickers & nonClickers** - emailCampaignId is mandatory. Fetch the list of clickers / non-clickers for a particular email campaign. * **unsubscribed** - emailCampaignId is mandatory. Fetch the list of all unsubscribed (blacklisted via any means) contacts for a particular email campaign. * **hardBounces & softBounces** - emailCampaignId is optional. Fetch the list of hard bounces / soft bounces for a particular / all email campaign(s).
     */
    #[JsonProperty('actionForEmailCampaigns')]
    public ?string $actionForEmailCampaigns;

    /**
     * @var ?value-of<RequestContactExportRequestCustomContactFilterActionForSmsCampaigns> $actionForSmsCampaigns **Mandatory if neither actionForContacts nor actionForEmailCampaigns is passed.** This will export the contacts on the basis of provided action applied on sms campaigns. * **unsubscribed** - Fetch the list of all unsubscribed (blacklisted via any means) contacts for all / particular sms campaigns. * **hardBounces & softBounces** - Fetch the list of hard bounces / soft bounces for all / particular sms campaigns.
     */
    #[JsonProperty('actionForSmsCampaigns')]
    public ?string $actionForSmsCampaigns;

    /**
     * @var ?DateTime $createdSince Considered only if **actionForContacts** is passed, ignored otherwise. Exports only the contacts created after the given date-time. The value must be a full RFC 3339 date-time: a date-only value such as `2026-10-01` is rejected, and so is a value without a timezone, so pass either the `Z` suffix or an explicit `+HH:MM` offset.
     */
    #[JsonProperty('createdSince'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdSince;

    /**
     * @var ?int $emailCampaignId Considered only if **actionForEmailCampaigns** is passed, ignored otherwise. **Mandatory if action is one of the following - openers, nonOpeners, clickers, nonClickers, unsubscribed.** The id of the email campaign for which the corresponding action shall be applied in the filter.
     */
    #[JsonProperty('emailCampaignId')]
    public ?int $emailCampaignId;

    /**
     * @var ?int $listId ID of the list. Considered only if **actionForContacts** is passed. At least one of listId, segmentId, modifiedSince or createdSince must be provided; listId and segmentId cannot be used together.
     */
    #[JsonProperty('listId')]
    public ?int $listId;

    /**
     * @var ?DateTime $modifiedSince Considered only if **actionForContacts** is passed, ignored otherwise. Exports only the contacts modified after the given date-time. The value must be a full RFC 3339 date-time: a date-only value such as `2026-10-01` is rejected, and so is a value without a timezone, so pass either the `Z` suffix or an explicit `+HH:MM` offset. Note that a contact's modification date changes on any update, not only on a subscription change.
     */
    #[JsonProperty('modifiedSince'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $modifiedSince;

    /**
     * @var ?int $segmentId ID of the segment. Considered only if **actionForContacts** is passed. At least one of listId, segmentId, modifiedSince or createdSince must be provided; listId and segmentId cannot be used together.
     */
    #[JsonProperty('segmentId')]
    public ?int $segmentId;

    /**
     * @var ?int $smsCampaignId Considered only if **actionForSmsCampaigns** is passed, ignored otherwise. The id of sms campaign for which the corresponding action shall be applied in the filter.
     */
    #[JsonProperty('smsCampaignId')]
    public ?int $smsCampaignId;

    /**
     * @param array{
     *   actionForContacts?: ?value-of<RequestContactExportRequestCustomContactFilterActionForContacts>,
     *   actionForEmailCampaigns?: ?value-of<RequestContactExportRequestCustomContactFilterActionForEmailCampaigns>,
     *   actionForSmsCampaigns?: ?value-of<RequestContactExportRequestCustomContactFilterActionForSmsCampaigns>,
     *   createdSince?: ?DateTime,
     *   emailCampaignId?: ?int,
     *   listId?: ?int,
     *   modifiedSince?: ?DateTime,
     *   segmentId?: ?int,
     *   smsCampaignId?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->actionForContacts = $values['actionForContacts'] ?? null;
        $this->actionForEmailCampaigns = $values['actionForEmailCampaigns'] ?? null;
        $this->actionForSmsCampaigns = $values['actionForSmsCampaigns'] ?? null;
        $this->createdSince = $values['createdSince'] ?? null;
        $this->emailCampaignId = $values['emailCampaignId'] ?? null;
        $this->listId = $values['listId'] ?? null;
        $this->modifiedSince = $values['modifiedSince'] ?? null;
        $this->segmentId = $values['segmentId'] ?? null;
        $this->smsCampaignId = $values['smsCampaignId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
