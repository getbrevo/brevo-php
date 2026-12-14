<?php

namespace Brevo\Automation\Types;

enum ValidateWorkflowRequestStepsItemType: string
{
    case SendEmail = "send_email";
    case TimeDelay = "time_delay";
    case AddToList = "add_to_list";
    case RemoveFromList = "remove_from_list";
    case UpdateContactAttribute = "update_contact_attribute";
    case CallWebhook = "call_webhook";
    case SendSms = "send_sms";
    case DeleteContact = "delete_contact";
    case BlocklistContact = "blocklist_contact";
    case StartAnotherWorkflow = "start_another_workflow";
    case GoToStep = "go_to_step";
    case PercentageSplit = "percentage_split";
}
