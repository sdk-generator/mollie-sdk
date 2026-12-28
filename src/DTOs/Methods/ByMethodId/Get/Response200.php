<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Methods\ByMethodId\Get;

use \MollieSDK\Collections\IssuerArray;
use \MollieSDK\Collections\Methods\ByMethodId\Get\Response200\Pricing;
use \MollieSDK\DTOs\{Amount, Image, Link5};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Link5 $_links;

    public string $description;

    public string $id;

    public Image $image;

    public IssuerArray $issuers;

    public ?Amount $maximumAmount;

    public ?Amount $minimumAmount;

    public Pricing $pricing;

    public string $resource;

    public string $status;
}
