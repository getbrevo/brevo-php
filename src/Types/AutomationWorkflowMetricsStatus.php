<?php

namespace Brevo\Types;

enum AutomationWorkflowMetricsStatus: string
{
    case Active = "active";
    case Pause = "pause";
    case Inactive = "inactive";
}
