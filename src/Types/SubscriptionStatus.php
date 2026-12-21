<?php

namespace Brevo\Types;

enum SubscriptionStatus: string
{
    case Subscribed = "subscribed";
    case Unsubscribed = "unsubscribed";
}
