<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\ArrayType;
use Brevo\Core\Types\Union;

class Order extends JsonSerializableType
{
    /**
     * @var float $amount Total amount of the order, including all shipping expenses, tax and the price of items.
     */
    #[JsonProperty('amount')]
    public float $amount;

    /**
     * @var ?OrderBilling $billing Billing details of an order.
     */
    #[JsonProperty('billing')]
    public ?OrderBilling $billing;

    /**
     * @var ?array<string> $coupons Coupons applied to the order. Stored case insensitive.
     */
    #[JsonProperty('coupons'), ArrayType(['string'])]
    public ?array $coupons;

    /**
     * @var string $createdAt UTC date-time when the order was created, in ISO 8601 format ending in `Z` (for example `2021-07-29T20:59:23Z`). Fractional seconds are accepted (`2021-07-29T20:59:23.383Z`). Timezone offsets such as `+01:00` are not supported: convert the date to UTC first.
     */
    #[JsonProperty('createdAt')]
    public string $createdAt;

    /**
     * @var string $id Unique ID of the order.
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var ?OrderIdentifiers $identifiers Identifies the contact associated with the order.
     */
    #[JsonProperty('identifiers')]
    public ?OrderIdentifiers $identifiers;

    /**
     * @var array<OrderProductsItem> $products
     */
    #[JsonProperty('products'), ArrayType([OrderProductsItem::class])]
    public array $products;

    /**
     * @var ?OrderShipping $shipping Shipping details of an order, when the recipient or ship-to address differs from billing.
     */
    #[JsonProperty('shipping')]
    public ?OrderShipping $shipping;

    /**
     * @var string $status State of the order.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var ?string $storeId ID of store where the order is placed
     */
    #[JsonProperty('storeId')]
    public ?string $storeId;

    /**
     * @var string $updatedAt UTC date-time when the order status was last changed, in ISO 8601 format ending in `Z` (for example `2021-07-30T10:59:23Z`). Fractional seconds are accepted (`2021-07-30T10:59:23.383Z`). Timezone offsets such as `+01:00` are not supported: convert the date to UTC first.
     */
    #[JsonProperty('updatedAt')]
    public string $updatedAt;

    /**
     * @var ?array<string, (
     *    string
     *   |float
     *   |bool
     * )> $metaInfo Additional order details such as a custom message, customer type or source. Values can be strings, numbers or booleans. Strings in RFC 3339 format (for example `2021-07-29T20:59:23Z`) are stored as dates.
     */
    #[JsonProperty('metaInfo'), ArrayType(['string' => new Union('string', 'float', 'bool')])]
    public ?array $metaInfo;

    /**
     * @param array{
     *   amount: float,
     *   createdAt: string,
     *   id: string,
     *   products: array<OrderProductsItem>,
     *   status: string,
     *   updatedAt: string,
     *   billing?: ?OrderBilling,
     *   coupons?: ?array<string>,
     *   identifiers?: ?OrderIdentifiers,
     *   shipping?: ?OrderShipping,
     *   storeId?: ?string,
     *   metaInfo?: ?array<string, (
     *    string
     *   |float
     *   |bool
     * )>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->amount = $values['amount'];
        $this->billing = $values['billing'] ?? null;
        $this->coupons = $values['coupons'] ?? null;
        $this->createdAt = $values['createdAt'];
        $this->id = $values['id'];
        $this->identifiers = $values['identifiers'] ?? null;
        $this->products = $values['products'];
        $this->shipping = $values['shipping'] ?? null;
        $this->status = $values['status'];
        $this->storeId = $values['storeId'] ?? null;
        $this->updatedAt = $values['updatedAt'];
        $this->metaInfo = $values['metaInfo'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
