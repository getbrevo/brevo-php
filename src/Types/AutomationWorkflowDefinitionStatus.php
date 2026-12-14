<?php

namespace Brevo\Types;

enum AutomationWorkflowDefinitionStatus: string
{
    case Active = "active";
    case Pause = "pause";
    case Inactive = "inactive";
}
