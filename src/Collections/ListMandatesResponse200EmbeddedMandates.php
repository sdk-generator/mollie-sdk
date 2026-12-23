<?php
declare(strict_types=1);

namespace MollieSDK\Collections;

use \MollieSDK\DTOs\Mandate;
use \TypedArray\TypedCollection;

final class ListMandatesResponse200EmbeddedMandates extends TypedCollection
{
    protected Mandate $type;
}
