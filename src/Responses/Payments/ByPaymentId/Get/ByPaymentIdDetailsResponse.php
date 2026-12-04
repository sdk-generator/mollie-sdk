<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Payments\ByPaymentId\Get;

final class ByPaymentIdDetailsResponse extends \SDKGenerator\Runtime\DTO
{
    public string $cardAudience;
    public string $cardCountryCode;
    public string $cardHolder;
    public string $cardLabel;
    public string $cardNumber;
    public string $cardSecurity;
    public string $cardToken;
    public string $feeRegion;
    public \MollieSDK\DTOs\QrCode $qrCode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cardAudience' => is_string($value) ? $this->cardAudience = $value : parent::assignMember($name, $value),
            'cardCountryCode' => is_string($value) ? $this->cardCountryCode = $value : parent::assignMember($name, $value),
            'cardHolder' => is_string($value) ? $this->cardHolder = $value : parent::assignMember($name, $value),
            'cardLabel' => is_string($value) ? $this->cardLabel = $value : parent::assignMember($name, $value),
            'cardNumber' => is_string($value) ? $this->cardNumber = $value : parent::assignMember($name, $value),
            'cardSecurity' => is_string($value) ? $this->cardSecurity = $value : parent::assignMember($name, $value),
            'cardToken' => is_string($value) ? $this->cardToken = $value : parent::assignMember($name, $value),
            'feeRegion' => is_string($value) ? $this->feeRegion = $value : parent::assignMember($name, $value),
            'qrCode' => $value instanceof \stdClass ? $this->qrCode = new \MollieSDK\DTOs\QrCode($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
