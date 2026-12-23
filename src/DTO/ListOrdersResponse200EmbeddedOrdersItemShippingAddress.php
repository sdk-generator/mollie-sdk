<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListOrdersResponse200EmbeddedOrdersItemShippingAddress extends DTO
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
