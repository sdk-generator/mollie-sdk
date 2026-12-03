<?php

declare(strict_types=1);

namespace MollieSDK\Responses\Orders\Get;

final class OrdersEmbeddedResponse extends \Dmorenof\SdkRuntime\DTO
{
    public \MollieSDK\Collections\Orders\Get\Embedded\EmbeddedOrdersCollection $orders;
}
