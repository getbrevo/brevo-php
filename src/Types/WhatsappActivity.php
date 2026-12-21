<?php

namespace Brevo\Types;

enum WhatsappActivity: string
{
    case Sent = "sent";
    case Received = "received";
    case Opened = "opened";
    case Unsubscribed = "unsubscribed";
    case Replied = "replied";
}
