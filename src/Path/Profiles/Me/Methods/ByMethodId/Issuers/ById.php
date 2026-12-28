<?php
declare(strict_types=1);

namespace MollieSDK\Path\Profiles\Me\Methods\ByMethodId\Issuers;

use \SDKRuntime\Request\UriParams;

final class ById extends UriParams
{
    public string $id;

    public string $methodId;
}
