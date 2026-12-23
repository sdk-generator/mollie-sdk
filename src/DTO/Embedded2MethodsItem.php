<?php
declare(strict_types=1);

namespace MollieSDK\DTO;

use \MollieSDK\Collections\{Embedded2MethodsItemIssuers, Embedded2MethodsItemPricing};
use \SDKRuntime\Models\DTO;

final class Embedded2MethodsItem extends DTO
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
