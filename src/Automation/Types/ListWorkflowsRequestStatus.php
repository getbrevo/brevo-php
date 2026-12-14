<?php

namespace Brevo\Automation\Types;

enum ListWorkflowsRequestStatus: string
{
    case Active = "active";
    case Pause = "pause";
    case Inactive = "inactive";
}
