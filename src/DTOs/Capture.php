<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \MollieSDK\DTOs\Capture\Links;
use \SDKRuntime\Models\DTO;

final class Capture extends DTO
{
    public Links $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $id;

    public string $mode;

    public string $paymentId;

    public string $resource;

    public ?Amount $settlementAmount;

    public string $shipmentId;
}
