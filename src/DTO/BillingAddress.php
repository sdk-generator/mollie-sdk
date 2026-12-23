<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingAddress extends DTO
{
    public string $city;

    public string $country;

    public string $postalCode;

    public string $region;

    public string $streetAndNumber;
}
