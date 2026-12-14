<?php

namespace Brevo\Automation\Types;

enum CreateWorkflowRequestTriggersItemOffsetUnit: string
{
    case Day = "day";
    case Week = "week";
    case Month = "month";
}
