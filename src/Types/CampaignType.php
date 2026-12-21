<?php

namespace Brevo\Types;

enum CampaignType: string
{
    case Any = "any";
    case Marketing = "marketing";
    case Transactional = "transactional";
}
