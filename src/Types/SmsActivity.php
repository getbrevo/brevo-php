<?php

namespace Brevo\Types;

enum SmsActivity: string
{
    case Sent = "sent";
    case Received = "received";
    case Clicked = "clicked";
    case Unsubscribed = "unsubscribed";
    case HardBounced = "hardBounced";
    case SoftBounced = "softBounced";
}
