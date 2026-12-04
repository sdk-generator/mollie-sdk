<?php

declare(strict_types=1);

namespace MollieSDK\DTOs\Billing;

final class Address extends \SDKGenerator\Runtime\DTO
{
    public string $city;
    public string $country;
    public string $postalCode;
    public string $region;
    public string $streetAndNumber;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'city' => is_string($value) ? $this->city = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'postalCode' => is_string($value) ? $this->postalCode = $value : parent::assignMember($name, $value),
            'region' => is_string($value) ? $this->region = $value : parent::assignMember($name, $value),
            'streetAndNumber' => is_string($value) ? $this->streetAndNumber = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
