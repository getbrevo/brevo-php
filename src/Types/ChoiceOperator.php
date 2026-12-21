<?php

namespace Brevo\Types;

enum ChoiceOperator: string
{
    case In = "in";
    case NotIn = "notIn";
}
