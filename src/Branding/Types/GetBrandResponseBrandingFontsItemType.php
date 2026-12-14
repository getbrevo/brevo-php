<?php

namespace Brevo\Branding\Types;

enum GetBrandResponseBrandingFontsItemType: string
{
    case Standard = "standard";
    case Webfont = "webfont";
    case Custom = "custom";
}
