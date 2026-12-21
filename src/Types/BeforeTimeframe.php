<?php

namespace Brevo\Types;

use Brevo\Core\Json\JsonSerializableType;
use DateTime;
use Brevo\Core\Json\JsonProperty;
use Brevo\Core\Types\Date;

/**
 * Strictly before the given day.
 */
class BeforeTimeframe extends JsonSerializableType
{
    /**
     * @var DateTime $date
     */
    #[JsonProperty('date'), Date(Date::TYPE_DATE)]
    public DateTime $date;

    /**
     * @param array{
     *   date: DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->date = $values['date'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
