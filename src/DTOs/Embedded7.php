<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\Collections\Embedded7Subscriptions;
use \SDKRuntime\Models\DTO;

final class Embedded7 extends DTO
{
    public Embedded7Subscriptions $subscriptions;
}
