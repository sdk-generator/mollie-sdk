<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\EmbeddedPayments;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public EmbeddedPayments $payments;
}
