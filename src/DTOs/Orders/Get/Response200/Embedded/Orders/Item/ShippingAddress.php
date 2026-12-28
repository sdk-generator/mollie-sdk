<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Orders\Get\Response200\Embedded\Orders\Item;

use \SDKRuntime\Models\DTO;

final class ShippingAddress extends DTO
{
    public string $city;

    public string $country;

    public string $email;

    public string $familyName;

    public string $givenName;

    public string $organizationName;

    public string $phone;

    public string $postalCode;

    public string $region;

    public string $streetAdditional;

    public string $streetAndNumber;

    public string $title;
}
