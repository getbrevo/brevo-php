<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;

/**
 * Shipping details of an order, when the recipient or ship-to address differs from billing.
 */
class OrderShipping extends JsonSerializableType
{
    /**
     * @var ?string $address Full shipping address.
     */
    #[JsonProperty('address')]
    public ?string $address;

    /**
     * @var ?string $city Exact city of the address.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $country Shipping country name.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var ?string $countryCode Shipping country 2-letter ISO code.
     */
    #[JsonProperty('countryCode')]
    public ?string $countryCode;

    /**
     * @var ?string $name Name of the shipping recipient.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $phone Phone number to contact for shipping questions. If invalid, it is dropped and the order is still accepted. Unlike `billing.phone`, it is never used to identify the contact.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $postCode Shipping postcode.
     */
    #[JsonProperty('postCode')]
    public ?string $postCode;

    /**
     * @var ?string $region Exact region (state/province) for shipping.
     */
    #[JsonProperty('region')]
    public ?string $region;

    /**
     * @param array{
     *   address?: ?string,
     *   city?: ?string,
     *   country?: ?string,
     *   countryCode?: ?string,
     *   name?: ?string,
     *   phone?: ?string,
     *   postCode?: ?string,
     *   region?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->address = $values['address'] ?? null;
        $this->city = $values['city'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->countryCode = $values['countryCode'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->postCode = $values['postCode'] ?? null;
        $this->region = $values['region'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
