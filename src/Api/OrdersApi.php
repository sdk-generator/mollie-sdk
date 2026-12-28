<?php
declare(strict_types=1);

namespace MollieSDK\Api;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\Order;
use \MollieSDK\DTOs\Orders\Post;
use \MollieSDK\DTOs\Orders\ByOrderId\Patch;
use \MollieSDK\DTOs\Orders\ByOrderId\Get\Response200 as GetResponse200;
use \MollieSDK\DTOs\Orders\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class OrdersApi extends MollieSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/orders',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Order {
        return self::call(
            method: Methods::POST,
            uri: '/orders',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => Order::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByOrderId(
        string $orderId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/orders/{orderId}',
            path: new UriParams(['orderId' => $orderId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [204 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByOrderId(
        string $orderId,
        ?Connector $connector = null,
    ): GetResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/orders/{orderId}',
            path: new UriParams(['orderId' => $orderId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByOrderId(
        string $orderId,
        Patch $body,
        ?Connector $connector = null,
    ): Order {
        return self::call(
            method: Methods::PATCH,
            uri: '/orders/{orderId}',
            path: new UriParams(['orderId' => $orderId]),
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
