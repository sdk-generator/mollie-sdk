<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetPaymentResponse200Details extends DTO
{
    public string $cardAudience;

    public string $cardCountryCode;

    public string $cardHolder;

    public string $cardLabel;

    public string $cardNumber;

    public string $cardSecurity;

    public string $cardToken;

    public string $feeRegion;

    public QrCode $qrCode;
}
