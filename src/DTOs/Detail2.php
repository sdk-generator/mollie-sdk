<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Detail2 extends \SDKGenerator\Runtime\DTO
{
    public string $cardAudience;
    public string $cardCountryCode;
    public string $cardHolder;
    public string $cardLabel;
    public string $cardNumber;
    public string $cardSecurity;
    public string $feeRegion;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cardAudience' => is_string($value) ? $this->cardAudience = $value : parent::assignMember($name, $value),
            'cardCountryCode' => is_string($value) ? $this->cardCountryCode = $value : parent::assignMember($name, $value),
            'cardHolder' => is_string($value) ? $this->cardHolder = $value : parent::assignMember($name, $value),
            'cardLabel' => is_string($value) ? $this->cardLabel = $value : parent::assignMember($name, $value),
            'cardNumber' => is_string($value) ? $this->cardNumber = $value : parent::assignMember($name, $value),
            'cardSecurity' => is_string($value) ? $this->cardSecurity = $value : parent::assignMember($name, $value),
            'feeRegion' => is_string($value) ? $this->feeRegion = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
