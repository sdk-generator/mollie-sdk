<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Payments\ByPaymentId\Captures\Get\Response200;

use \MollieSDK\Collections\ListCapturesResponse200EmbeddedCaptures;
use \SDKRuntime\Models\DTO;

final class Embedded extends DTO
{
    public ListCapturesResponse200EmbeddedCaptures $captures;
}
