<?php

namespace Brevo\Automation\Types;

enum GetWorkflowMetricsRequestDateRange: string
{
    case Last7Days = "last_7_days";
    case Last30Days = "last_30_days";
    case Last90Days = "last_90_days";
}
