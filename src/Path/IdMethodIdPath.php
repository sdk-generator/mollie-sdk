<?php
declare(strict_types=1);

namespace MollieSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IdMethodIdPath extends UriParams
{
    #[Required]
    public string $id;

    #[Required]
    public string $methodId;
}
