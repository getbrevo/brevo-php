<?php

namespace Brevo\MasterAccount\Types;

enum CreateSubAccountApiKeyRequestPrivilegesItemAction: string
{
    case Read = "read";
    case ReadWrite = "read_write";
    case All = "all";
    case None = "none";
}
