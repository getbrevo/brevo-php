<?php

namespace Brevo\MasterAccount\Types;

enum CreateSubAccountApiKeyRequestAccessMode: string
{
    case Full = "full";
    case Restricted = "restricted";
}
