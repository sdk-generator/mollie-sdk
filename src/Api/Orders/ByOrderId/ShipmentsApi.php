<?php
declare(strict_types=1);

namespace MollieSDK\Api\Orders\ByOrderId;

use \UnexpectedValueException;
use \MollieSDK\MollieSDK;
use \MollieSDK\DTOs\{Shipment, Shipment2};
use \MollieSDK\DTOs\Orders\ByOrderId\Shipments\Post;
use \MollieSDK\DTOs\Orders\ByOrderId\Shipments\ById\Patch;
use \MollieSDK\DTOs\Orders\ByOrderId\Shipments\Get\Response200;
use \MollieSDK\Path\Orders\ByOrderId\Shipments\ById;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ShipmentsApi extends MollieSDK
{
    public static function getByOrderId(
        string $orderId,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/orders/{orderId}/shipments',
            path: new UriParams(['orderId' => $orderId]),
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postByOrderId(
        string $orderId,
        Post $body,
        ?Connector $connector = null,
    ): Shipment {
        return self::call(
            method: Methods::POST,
            uri: '/orders/{orderId}/shipments',
            path: new UriParams(['orderId' => $orderId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [201 => Shipment::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByOrderIdAndId(
        ById $path,
        ?Connector $connector = null,
    ): Shipment2 {
        return self::call(
            method: Methods::GET,
            uri: '/orders/{orderId}/shipments/{id}',
            path: $path,
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Shipment2::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function patchByOrderIdAndId(
        ById $path,
        Patch $body,
        ?Connector $connector = null,
    ): Shipment {
        return self::call(
            method: Methods::PATCH,
            uri: '/orders/{orderId}/shipments/{id}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Shipment::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
