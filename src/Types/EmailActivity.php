<?php

namespace Brevo\Types;

enum EmailActivity: string
{
    case Sent = "sent";
    case Received = "received";
    case Opened = "opened";
    case Clicked = "clicked";
    case Unsubscribed = "unsubscribed";
    case HardBounced = "hardBounced";
    case SoftBounced = "softBounced";
}
