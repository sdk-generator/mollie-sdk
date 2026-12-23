<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Detail2 extends DTO
{
    public string $cardAudience;

    public string $cardCountryCode;

    public string $cardHolder;

    public string $cardLabel;

    public string $cardNumber;

    public string $cardSecurity;

    public string $feeRegion;
}
