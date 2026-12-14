<?php

namespace Brevo\Automation\Types;

enum ValidateWorkflowRequestTriggersItemWhen: string
{
    case SameDay = "same_day";
    case BeforeTheDate = "before_the_date";
    case AfterTheDate = "after_the_date";
}
