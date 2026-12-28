<?php
declare(strict_types=1);

namespace MollieSDK\DTOs\Wallets\Applepay\Sessions;

use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $domain;

    public string $validationUrl;
}
