<?php

declare(strict_types=1);

namespace MollieSDK\DTOs;

final class Embedded extends \Dmorenof\SdkRuntime\DTO
{
    public \MollieSDK\Collections\Embedded\PaymentsCollection $payments;
}
