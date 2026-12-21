<?php

namespace Brevo\Types;

enum PresenceOperator: string
{
    case IsSet = "isSet";
    case IsNotSet = "isNotSet";
}
