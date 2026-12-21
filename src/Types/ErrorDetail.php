<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

class ErrorDetail extends JsonSerializableType
{
    /**
     * @var string $path
     */
    #[JsonProperty('path')]
    public string $path;

    /**
     * @var string $code We may add new codes over time, so handle codes that are not listed. Current values: `required`, `unknown_condition_type`, `unknown_field`, `out_of_range`, `invalid_value`, `invalid_operator_value`, `invalid_range`, `conflicting_fields`, `performed_not_allowed`, `field_not_allowed_for_activity`, `filter_type_mismatch`, `unknown_attribute`, `unknown_category_value`, `unknown_list`, `unknown_folder`, `unknown_consent_group`, `unknown_campaign`, `unknown_event`, `unknown_event_property`, `campaign_type_mismatch`, `ambiguous_event_source`, `property_filters_not_supported`, `feature_not_enabled`, `too_many_conditions`, `too_many_values`, `duplicate_name`.
     */
    #[JsonProperty('code')]
    public string $code;

    /**
     * @var string $message
     */
    #[JsonProperty('message')]
    public string $message;

    /**
     * @param array{
     *   path: string,
     *   code: string,
     *   message: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->path = $values['path'];
        $this->code = $values['code'];
        $this->message = $values['message'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
