<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{CreateOrderRefundBody, CreateOrderRefundResponse201};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OrdersRefundsApi extends MollieSDK
{
    public static function postByOrderId(
        string $orderId,
        CreateOrderRefundBody $body,
        ?Connector $connector = null,
    ): CreateOrderRefundResponse201 {
        return self::call(
            method: Methods::POST,
            uri: '/orders/{orderId}/refunds',
            path: new UriParams(['orderId' => $orderId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => CreateOrderRefundResponse201::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
