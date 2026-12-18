<?php

namespace Brevo\Types;

enum CorporateSubAccountApiKeyPrivilegesItemAction: string
{
    case Read = "read";
    case ReadWrite = "read_write";
    case All = "all";
    case None = "none";
}
