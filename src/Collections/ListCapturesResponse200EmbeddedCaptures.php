<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Capture;
use \TypedArray\TypedCollection;

final class ListCapturesResponse200EmbeddedCaptures extends TypedCollection
{
    protected Capture $type;
}
