<?php

namespace Brevo\EmailEditor\Types;

enum ConvertHtmlResponseNotKeptStyleRulesNotCopiedItemReason: string
{
    case Mobile = "mobile";
    case DarkMode = "dark-mode";
    case PseudoClass = "pseudo-class";
    case Font = "font";
    case OtherAtRule = "other-at-rule";
}
