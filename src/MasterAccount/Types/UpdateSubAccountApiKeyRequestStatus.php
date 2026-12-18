<?php

namespace Brevo\MasterAccount\Types;

enum UpdateSubAccountApiKeyRequestStatus: string
{
    case Active = "active";
    case Inactive = "inactive";
}
