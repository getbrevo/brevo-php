<?php

namespace Brevo\Types;

enum IdFilterOperator: string
{
    case In = "in";
    case NotIn = "notIn";
}
