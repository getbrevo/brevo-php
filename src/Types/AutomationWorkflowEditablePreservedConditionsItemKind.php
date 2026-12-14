<?php

namespace Brevo\Types;

enum AutomationWorkflowEditablePreservedConditionsItemKind: string
{
    case Exit = "exit";
    case Reset = "reset";
}
