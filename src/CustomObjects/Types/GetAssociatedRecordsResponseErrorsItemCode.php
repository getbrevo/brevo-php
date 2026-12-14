<?php

namespace Brevo\CustomObjects\Types;

enum GetAssociatedRecordsResponseErrorsItemCode: string
{
    case NotFound = "not_found";
    case InvalidIdentifier = "invalid_identifier";
    case DuplicateIdentifier = "duplicate_identifier";
}
