<?php

namespace Brevo\Branding\Types;

enum UpdateBrandRequestFontsItemType: string
{
    case Standard = "standard";
    case Webfont = "webfont";
    case Custom = "custom";
}
