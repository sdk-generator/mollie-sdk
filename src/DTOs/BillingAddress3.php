<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BillingAddress3 extends DTO
{
    public string $city;

    public string $country;

    public string $email;

    public string $familyName;

    public string $givenName;

    public string $phone;

    public string $postalCode;

    public string $region;

    public string $streetAndNumber;

    public string $title;
}
