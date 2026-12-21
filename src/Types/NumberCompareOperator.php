<?php

namespace Brevo\Types;

enum NumberCompareOperator: string
{
    case Equals = "equals";
    case NotEquals = "notEquals";
    case GreaterThan = "greaterThan";
    case GreaterThanOrEqual = "greaterThanOrEqual";
    case LessThan = "lessThan";
    case LessThanOrEqual = "lessThanOrEqual";
}
