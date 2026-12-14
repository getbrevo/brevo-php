<?php

namespace Brevo\Automation\Types;

enum ValidateWorkflowRequestTriggersItemType: string
{
    case AddedToLists = "added_to_lists";
    case OrderCreated = "order_created";
    case CartUpdated = "cart_updated";
    case CustomEvent = "custom_event";
    case ContactMatchOneSegment = "contact_match_one_segment";
    case Anniversary = "anniversary";
    case PageVisited = "page_visited";
    case RemovedFromLists = "removed_from_lists";
    case ManualTrigger = "manual_trigger";
}
