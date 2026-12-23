<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTO\Capture;
use \TypedArray\TypedCollection;

final class ListCapturesResponse200EmbeddedCaptures extends TypedCollection
{
    protected Capture $type;
}
