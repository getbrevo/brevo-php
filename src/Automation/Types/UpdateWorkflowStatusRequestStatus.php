<?php

namespace Brevo\Automation\Types;

enum UpdateWorkflowStatusRequestStatus: string
{
    case Active = "active";
    case Pause = "pause";
    case Inactive = "inactive";
}
