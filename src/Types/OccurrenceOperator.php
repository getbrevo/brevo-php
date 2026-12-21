<?php

namespace Brevo\Types;

enum OccurrenceOperator: string
{
    case AtLeast = "atLeast";
    case MoreThan = "moreThan";
    case Equals = "equals";
    case AtMost = "atMost";
    case LessThan = "lessThan";
    case NotEquals = "notEquals";
}
