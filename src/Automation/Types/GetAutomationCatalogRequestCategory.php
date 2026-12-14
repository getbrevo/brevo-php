<?php

namespace Brevo\Automation\Types;

enum GetAutomationCatalogRequestCategory: string
{
    case Contacts = "contacts";
    case Messaging = "messaging";
    case Forms = "forms";
    case Ecommerce = "ecommerce";
    case Email = "email";
    case Whatsapp = "whatsapp";
    case Webhooks = "webhooks";
    case Automations = "automations";
    case Conversations = "conversations";
    case Wallet = "wallet";
    case Deals = "deals";
    case Meetings = "meetings";
    case Quote = "quote";
    case Loyalty = "loyalty";
    case Phone = "phone";
    case Website = "website";
    case Payment = "payment";
    case Push = "push";
    case Product = "product";
    case Custom = "custom";
    case Conditions = "conditions";
    case Crm = "crm";
}
