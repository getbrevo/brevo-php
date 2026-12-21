<?php

namespace Brevo\Types;

enum Channel: string
{
    case Email = "email";
    case Sms = "sms";
    case Whatsapp = "whatsapp";
}
