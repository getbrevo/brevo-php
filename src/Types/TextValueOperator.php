<?php

namespace Brevo\Types;

enum TextValueOperator: string
{
    case Equals = "equals";
    case NotEquals = "notEquals";
    case Contains = "contains";
    case NotContains = "notContains";
    case StartsWith = "startsWith";
    case NotStartsWith = "notStartsWith";
    case EndsWith = "endsWith";
    case NotEndsWith = "notEndsWith";
}
