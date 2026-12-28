<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId\Captures\Get\Response200;

use \MollieSDK\Collections\CaptureArray;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public CaptureArray $captures;
}
