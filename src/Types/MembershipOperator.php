<?php

namespace Brevo\Types;

enum MembershipOperator: string
{
    case InAny = "inAny";
    case NotInAny = "notInAny";
}
