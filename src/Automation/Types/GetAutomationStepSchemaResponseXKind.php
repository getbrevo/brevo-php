<?php

namespace Brevo\Automation\Types;

enum GetAutomationStepSchemaResponseXKind: string
{
    case Trigger = "trigger";
    case Step = "step";
}
