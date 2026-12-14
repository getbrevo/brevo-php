<?php

namespace Brevo\CustomObjects\Types;

enum GetAssociatedRecordsRequestIdentifierType: string
{
    case ObjectId = "object_id";
    case ExtId = "ext_id";
    case ContactId = "contact_id";
    case EmailId = "email_id";
    case PhoneId = "phone_id";
    case WhatsappId = "whatsapp_id";
    case LandlineNumberId = "landline_number_id";
}
