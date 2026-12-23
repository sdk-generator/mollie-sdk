<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTO\{CancelOrderLineBody, Order, UpdateOrderLineBody};
use \MollieSDK\Path\IdOrderIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OrdersLinesApi extends MollieSDK
{
    public static function deleteByOrderId(
        string $orderId,
        CancelOrderLineBody $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/orders/{orderId}/lines',
            path: new UriParams(['orderId' => $orderId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector),
        );
    }

    public static function patchByOrderIdAndId(
        IdOrderIdPath $path,
        UpdateOrderLineBody $body,
        ?Connector $connector = null,
    ): Order {
        return self::call(
            method: Methods::PATCH,
            uri: '/orders/{orderId}/lines/{id}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Order::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
