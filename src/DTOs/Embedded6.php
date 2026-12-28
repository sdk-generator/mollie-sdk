<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\PaymentLinkArray;
use \SDKRuntime\Models\DTO;

final class Embedded6 extends DTO
{
    public PaymentLinkArray $payment_links;
}
