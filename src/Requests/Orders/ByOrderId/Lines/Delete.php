<?php

declare(strict_types=1);

namespace MollieSDK\Requests\Orders\ByOrderId\Lines;

final class Delete extends \Dmorenof\SdkRuntime\DTO
{
    public \MollieSDK\Collections\Orders\ByOrderId\Lines\Delete\LinesLinesCollection $lines;
}
