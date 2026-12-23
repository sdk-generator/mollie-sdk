<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Embedded2\Methods;

use \MollieSDK\Collections\{Embedded2MethodsItemIssuers, Embedded2MethodsItemPricing};
use \MollieSDK\DTOs\{Amount, Image, Link4};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public Link4 $_links;

    public string $description;

    public string $id;

    public Image $image;

    public Embedded2MethodsItemIssuers $issuers;

    public ?Amount $maximumAmount;

    public ?Amount $minimumAmount;

    public Embedded2MethodsItemPricing $pricing;

    public string $resource;

    public ?string $status;
}
