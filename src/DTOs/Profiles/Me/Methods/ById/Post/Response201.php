<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Profiles\Me\Methods\ById\Post;

use \MollieSDK\DTOs\{Amount, Image, Link5};
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public Link5 $_links;

    public string $description;

    public string $id;

    public Image $image;

    public ?Amount $maximumAmount;

    public ?Amount $minimumAmount;

    public string $resource;

    public string $status;
}
