<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\Get\Embedded\OrdersItem;

final class ShippingAddressResponse extends \SDKGenerator\Runtime\DTO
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

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'city' => is_string($value) ? $this->city = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'familyName' => is_string($value) ? $this->familyName = $value : parent::assignMember($name, $value),
            'givenName' => is_string($value) ? $this->givenName = $value : parent::assignMember($name, $value),
            'organizationName' => is_string($value) ? $this->organizationName = $value : parent::assignMember($name, $value),
            'phone' => is_string($value) ? $this->phone = $value : parent::assignMember($name, $value),
            'postalCode' => is_string($value) ? $this->postalCode = $value : parent::assignMember($name, $value),
            'region' => is_string($value) ? $this->region = $value : parent::assignMember($name, $value),
            'streetAdditional' => is_string($value) ? $this->streetAdditional = $value : parent::assignMember($name, $value),
            'streetAndNumber' => is_string($value) ? $this->streetAndNumber = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
