<?php
declare(strict_types=1);

namespace MollieSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Issuer extends DTO
{
    public string $id;

    public Image $image;

    public string $name;

    public string $resource;
}
