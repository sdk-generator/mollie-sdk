<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\Embedded6PaymentLinks;
use \SDKRuntime\Models\DTO;

final class Embedded6 extends DTO
{
    public Embedded6PaymentLinks $payment_links;
}
