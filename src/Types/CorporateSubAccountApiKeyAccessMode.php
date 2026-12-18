<?php

namespace Brevo\Types;

enum CorporateSubAccountApiKeyAccessMode: string
{
    case Full = "full";
    case Restricted = "restricted";
}
