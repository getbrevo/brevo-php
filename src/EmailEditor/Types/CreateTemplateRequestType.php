<?php

namespace Brevo\EmailEditor\Types;

enum CreateTemplateRequestType: string
{
    case Template = "template";
    case AutomationTemplate = "automation_template";
}
