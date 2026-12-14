<?php

namespace Brevo\Branding\Types;

enum UpdateBrandRequestPartialUpdateField: string
{
    case Logo = "logo";
    case Colors = "colors";
    case SocialMediaLinks = "socialMediaLinks";
    case Fonts = "fonts";
}
