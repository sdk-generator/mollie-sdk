<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Embedded extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Embedded\PaymentsCollection $payments;
}
