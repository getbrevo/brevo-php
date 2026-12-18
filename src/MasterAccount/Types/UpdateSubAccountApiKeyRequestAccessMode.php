<?php

namespace Brevo\MasterAccount\Types;

enum UpdateSubAccountApiKeyRequestAccessMode: string
{
    case Full = "full";
    case Restricted = "restricted";
}
