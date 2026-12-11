<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\Get;

final class OrdersEmbeddedResponse extends \SDKGenerator\Runtime\DTO
{
    public \MollieSDK\Collections\Responses\Orders\Get\Embedded\EmbeddedOrdersResponseArray $orders;
}
