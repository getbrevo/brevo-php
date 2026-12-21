<?php

namespace Brevo\Types;

enum CountStatus: string
{
    case Computed = "computed";
    case InProgress = "inProgress";
    case Unavailable = "unavailable";
}
