<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Chargeback extends DTO
{
    public Embedded4 $_embedded;

    public Link7 $_links;

    public ?Amount $amount;

    public string $createdAt;

    public string $id;

    public string $paymentId;

    public string $resource;

    public ?Amount $settlementAmount;
}
