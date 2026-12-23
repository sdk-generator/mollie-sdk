<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\{GetMethodResponse200Issuers, GetMethodResponse200Pricing};
use \SDKRuntime\Models\DTO;

final class GetMethodResponse200 extends DTO
{
    public Link5 $_links;

    public string $description;

    public string $id;

    public Image $image;

    public GetMethodResponse200Issuers $issuers;

    public ?Amount $maximumAmount;

    public ?Amount $minimumAmount;

    public GetMethodResponse200Pricing $pricing;

    public string $resource;

    public string $status;
}
